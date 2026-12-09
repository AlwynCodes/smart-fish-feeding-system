#include <Arduino.h>
#include <ArduinoJson.h>
#include <ESP32Servo.h>
#include <Preferences.h>
#include <WiFi.h>
#include <WiFiClientSecure.h>
#include <PubSubClient.h>
#include <ArduinoOTA.h>
#include <NimBLEDevice.h>
#if __has_include("secrets.h")
#include "secrets.h"
#else
// Keep local serial and Bluetooth feeding available before credentials are configured.
constexpr char WIFI_SSID[] = "";
constexpr char WIFI_PASSWORD[] = "";
constexpr char MQTT_USERNAME[] = "";
constexpr char MQTT_PASSWORD[] = "";
#endif
#include "emqx_root_ca.h"
#include <time.h>
#include <sys/time.h>
#include <cstring>

// SG90 positional servo on the feeder gate. Adjust these angles to match the
// actual closed/open positions of the mechanism without forcing the linkage.
constexpr int SERVO_PIN = 18;
constexpr int GREEN_LED_PIN = 25;   // Blinks while dispensing or identifying
constexpr int RED_LED_PIN = 26;     // Heartbeat burst while awake; off in Eco Sleep
constexpr int FEED_BUTTON_PIN = 27; // Button from GPIO to GND, active-low
constexpr unsigned long BUTTON_DEBOUNCE_MS = 50;
constexpr unsigned long PASSCODE_RESET_HOLD_MS = 10000;
constexpr unsigned long SERVO_DETACH_DELAY_MS = 650;
constexpr unsigned long IDENTIFY_DURATION_MS = 3500;
constexpr unsigned long RED_BURST_INTERVAL_MS = 3000;
constexpr unsigned long LED_BLINK_HALF_PERIOD_MS = 100;
constexpr unsigned long RED_BURST_DURATION_MS = 600;
constexpr int CLOSED_ANGLE = 0;
constexpr int OPEN_ANGLE = 90;
constexpr unsigned long DEFAULT_FEED_DURATION_MS = 564; // ~20 g at calibrated 28.22 ms/g
constexpr unsigned long MAX_FEED_DURATION_MS = 60000;
constexpr char MQTT_HOST[] = "g34c039c.ala.asia-southeast1.emqxsl.com";
constexpr uint16_t MQTT_PORT = 8883;
constexpr char FEEDER_ID[] = "pond-feeder-01";
constexpr char DEFAULT_FEEDER_PASSCODE[] = "123456";
constexpr unsigned long MQTT_RETRY_INTERVAL_MS = 30000;
constexpr unsigned long MQTT_STATUS_AWAKE_INTERVAL_MS = 15000;
constexpr unsigned long MQTT_STATUS_SLEEP_INTERVAL_MS = 25000;
constexpr unsigned long WIFI_RETRY_INTERVAL_MS = 5000;
constexpr unsigned long VALID_UNIX_TIME = 1700000000UL;
constexpr long MANILA_UTC_OFFSET_SEC = 8L * 3600L;
constexpr size_t MAX_LOCAL_SCHEDULES = 10;
constexpr char BLE_SERVICE_UUID[] = "8d2f5a10-4c71-4f59-9e31-1b2e3d4c5a60";
constexpr char BLE_COMMAND_UUID[] = "8d2f5a11-4c71-4f59-9e31-1b2e3d4c5a60";
constexpr char BLE_STATUS_UUID[] = "8d2f5a12-4c71-4f59-9e31-1b2e3d4c5a60";

struct LocalSchedule {
    bool active;
    uint16_t minuteOfDay;
    uint8_t dayMask; // bit 0 = Sun, bit 1 = Mon ... bit 6 = Sat; 0x7F = every day
    uint32_t durationMs;
};

Servo feederServo;
Preferences preferences;
WiFiClientSecure mqttTlsClient;
WiFiClient mqttPlainClient;
PubSubClient mqttClient(mqttPlainClient);

bool isFeeding = false;
bool isSleeping = false;
bool sleepBySchedule = false;
bool nightSleepEnabled = false;
int nightSleepStartMin = 19 * 60; // 19:00
int nightSleepEndMin = 6 * 60;    // 06:00
bool nightWindowInitialized = false;
bool lastNightWindowActive = false;

LocalSchedule localSchedules[MAX_LOCAL_SCHEDULES];
size_t localScheduleCount = 0;
long tzOffsetSec = MANILA_UTC_OFFSET_SEC;
long lastScheduleMinuteKey = -1;
long lastDispensedMinuteKey = -1;

bool servoDetachPending = false;
unsigned long servoDetachAt = 0;
unsigned long identifyUntil = 0;

bool mqttClockReady = false;
bool bleClockSynced = false;
BLECharacteristic *bleStatusCharacteristic = nullptr;
portMUX_TYPE bleMux = portMUX_INITIALIZER_UNLOCKED;
char blePendingPayload[1536] = {};
volatile bool hasBlePendingPayload = false;

unsigned long feedingStartedAt = 0;
unsigned long feedDurationMs = DEFAULT_FEED_DURATION_MS;
unsigned long lastMqttAttemptAt = 0;
unsigned long lastStatusPublishedAt = 0;
unsigned long lastWifiRetryAt = 0;

String feederPasscode = DEFAULT_FEEDER_PASSCODE;
String activeCommandId;
String lastRemoteCommandId;
String lastRemoteCommandResult;
String serialInput;

bool lastButtonReading = HIGH;
bool stableButtonState = HIGH;
unsigned long buttonStateChangedAt = 0;
unsigned long buttonPressedAt = 0;
bool buttonHoldHandled = false;

void updateStatusLeds();
void startFeeding(unsigned long durationMs);
void closeGate();
void publishDeviceStatus(bool retain = true);
void publishBleStatus(const char *authEvent = nullptr, const char *errorMsg = nullptr);
void setSleepMode(bool sleeping, bool fromSchedule);

void moveServo(int angle, bool detachAfterMove) {
    if (!feederServo.attached()) {
        feederServo.setPeriodHertz(50);
        feederServo.attach(SERVO_PIN, 500, 2400);
    }
    feederServo.write(angle);
    if (detachAfterMove) {
        servoDetachPending = true;
        servoDetachAt = millis() + SERVO_DETACH_DELAY_MS;
    } else {
        servoDetachPending = false;
    }
}

void updateServoIdlePower() {
    if (!isFeeding && servoDetachPending && millis() >= servoDetachAt) {
        servoDetachPending = false;
        if (feederServo.attached()) {
            feederServo.detach();
        }
    }
}

String formatMinutesHHMM(int totalMinutes) {
    const int normalized = ((totalMinutes % 1440) + 1440) % 1440;
    char buf[6];
    snprintf(buf, sizeof(buf), "%02d:%02d", normalized / 60, normalized % 60);
    return String(buf);
}

int parseHHMMToMinutes(const char *hhmm, int fallback) {
    if (!hhmm || strlen(hhmm) < 5 || hhmm[2] != ':') return fallback;
    const int hour = (hhmm[0] - '0') * 10 + (hhmm[1] - '0');
    const int minute = (hhmm[3] - '0') * 10 + (hhmm[4] - '0');
    if (hour < 0 || hour > 23 || minute < 0 || minute > 59) return fallback;
    return hour * 60 + minute;
}

bool isMinuteInWindow(int currentMin, int startMin, int endMin) {
    if (startMin == endMin) return false;
    if (startMin < endMin) {
        return currentMin >= startMin && currentMin < endMin;
    }
    // Overnight window (e.g., 19:00 -> 06:00)
    return currentMin >= startMin || currentMin < endMin;
}

void saveSettingsToPreferences() {
    preferences.begin("feedsense", false);
    preferences.putString("passcode", feederPasscode);
    preferences.putBool("sleeping", isSleeping);
    preferences.putBool("sleep_sched", sleepBySchedule);
    preferences.putBool("night_en", nightSleepEnabled);
    preferences.putInt("night_st", nightSleepStartMin);
    preferences.putInt("night_end", nightSleepEndMin);
    preferences.end();
}

bool isClockReady() {
    return (mqttClockReady || bleClockSynced) && time(nullptr) >= static_cast<time_t>(VALID_UNIX_TIME);
}

uint8_t dayNameToBit(const char *name) {
    if (!name) return 0;
    if (strcmp(name, "Sunday") == 0) return 1 << 0;
    if (strcmp(name, "Monday") == 0) return 1 << 1;
    if (strcmp(name, "Tuesday") == 0) return 1 << 2;
    if (strcmp(name, "Wednesday") == 0) return 1 << 3;
    if (strcmp(name, "Thursday") == 0) return 1 << 4;
    if (strcmp(name, "Friday") == 0) return 1 << 5;
    if (strcmp(name, "Saturday") == 0) return 1 << 6;
    return 0;
}

void parseSchedulesArray(JsonArrayConst arr) {
    localScheduleCount = 0;
    for (JsonObjectConst item : arr) {
        if (localScheduleCount >= MAX_LOCAL_SCHEDULES) break;
        const int minuteOfDay = parseHHMMToMinutes(item["t"] | (item["time"] | ""), -1);
        const unsigned long durationMs = item["d"] | (item["duration_ms"] | 0UL);
        if (minuteOfDay < 0 || durationMs == 0 || durationMs > MAX_FEED_DURATION_MS) continue;

        uint8_t mask = 0;
        if (item["m"].is<int>()) {
            mask = static_cast<uint8_t>(item["m"].as<int>() & 0x7F);
        } else if (item["days"].is<JsonArrayConst>()) {
            for (const char *day : item["days"].as<JsonArrayConst>()) {
                mask |= dayNameToBit(day);
            }
        }
        if (mask == 0) mask = 0x7F; // Every day

        localSchedules[localScheduleCount].active = item["a"] | (item["active"] | true);
        localSchedules[localScheduleCount].minuteOfDay = static_cast<uint16_t>(minuteOfDay);
        localSchedules[localScheduleCount].dayMask = mask;
        localSchedules[localScheduleCount].durationMs = static_cast<uint32_t>(durationMs);
        localScheduleCount++;
    }
}

void saveLocalSchedulesToPreferences() {
    JsonDocument doc;
    JsonArray arr = doc.to<JsonArray>();
    for (size_t i = 0; i < localScheduleCount; ++i) {
        JsonObject obj = arr.add<JsonObject>();
        obj["a"] = localSchedules[i].active;
        obj["t"] = formatMinutesHHMM(localSchedules[i].minuteOfDay);
        obj["m"] = localSchedules[i].dayMask;
        obj["d"] = localSchedules[i].durationMs;
    }
    String encoded;
    serializeJson(doc, encoded);
    preferences.begin("feedsense", false);
    preferences.putString("sched_json", encoded);
    preferences.putLong("tz_off", tzOffsetSec);
    preferences.end();
}

void loadSettingsFromPreferences() {
    preferences.begin("feedsense", true);
    feederPasscode = preferences.getString("passcode", DEFAULT_FEEDER_PASSCODE);
    if (feederPasscode.length() < 4 || feederPasscode.length() > 32) {
        feederPasscode = DEFAULT_FEEDER_PASSCODE;
    }
    isSleeping = preferences.getBool("sleeping", false);
    sleepBySchedule = preferences.getBool("sleep_sched", false);
    nightSleepEnabled = preferences.getBool("night_en", false);
    nightSleepStartMin = preferences.getInt("night_st", 19 * 60);
    nightSleepEndMin = preferences.getInt("night_end", 6 * 60);
    tzOffsetSec = preferences.getLong("tz_off", MANILA_UTC_OFFSET_SEC);
    const String schedJson = preferences.getString("sched_json", "[]");
    preferences.end();

    JsonDocument doc;
    if (!deserializeJson(doc, schedJson) && doc.is<JsonArray>()) {
        parseSchedulesArray(doc.as<JsonArrayConst>());
    }
}

void applyWifiPowerPolicy() {
    // ESP32 requires Wi-Fi modem sleep to stay enabled whenever BLE is active.
    WiFi.setSleep(isSleeping ? WIFI_PS_MAX_MODEM : WIFI_PS_MIN_MODEM);
}

void publishBleStatus(const char *authEvent, const char *errorMsg) {
    if (!bleStatusCharacteristic) return;
    JsonDocument status;
    status["online"] = true;
    status["feeding"] = isFeeding;
    status["sleeping"] = isSleeping;
    status["feeder"] = FEEDER_ID;
    status["night_enabled"] = nightSleepEnabled;
    status["night_start"] = formatMinutesHHMM(nightSleepStartMin);
    status["night_end"] = formatMinutesHHMM(nightSleepEndMin);
    if (authEvent) {
        status["event"] = authEvent;
    }
    if (errorMsg) {
        status["error"] = errorMsg;
    }
    char payload[320];
    const size_t length = serializeJson(status, payload, sizeof(payload));
    bleStatusCharacteristic->setValue(reinterpret_cast<uint8_t *>(payload), length);
    bleStatusCharacteristic->notify();
}

class FeedSenseBleCommand final : public BLECharacteristicCallbacks {
    void onWrite(BLECharacteristic *characteristic) override {
        const std::string value = characteristic->getValue();
        if (value.empty() || value.size() >= sizeof(blePendingPayload)) return;
        portENTER_CRITICAL(&bleMux);
        memcpy(blePendingPayload, value.data(), value.size());
        blePendingPayload[value.size()] = '\0';
        hasBlePendingPayload = true;
        portEXIT_CRITICAL(&bleMux);
    }
};

void beginBluetooth() {
    const String bleName = String("FeedSense ") + FEEDER_ID;
    BLEDevice::init(bleName.c_str());
    BLEDevice::setMTU(256);
    BLEServer *server = BLEDevice::createServer();
    BLEService *service = server->createService(BLE_SERVICE_UUID);
    BLECharacteristic *command = service->createCharacteristic(
        BLE_COMMAND_UUID, NIMBLE_PROPERTY::WRITE | NIMBLE_PROPERTY::WRITE_NR);
    command->setCallbacks(new FeedSenseBleCommand());
    bleStatusCharacteristic = service->createCharacteristic(
        BLE_STATUS_UUID, NIMBLE_PROPERTY::READ | NIMBLE_PROPERTY::NOTIFY);

    JsonDocument initialStatus;
    initialStatus["online"] = true;
    initialStatus["feeding"] = false;
    initialStatus["sleeping"] = isSleeping;
    initialStatus["feeder"] = FEEDER_ID;
    char initialPayload[192];
    serializeJson(initialStatus, initialPayload, sizeof(initialPayload));
    bleStatusCharacteristic->setValue(initialPayload);

    service->start();
    BLEAdvertising *advertising = BLEDevice::getAdvertising();
    advertising->addServiceUUID(BLE_SERVICE_UUID);
    advertising->setScanResponse(true);
    advertising->start();
    Serial.printf("Bluetooth ready; advertise name: %s\n", bleName.c_str());
}

String feederTopic(const char *suffix) {
    return String("feedsense/") + FEEDER_ID + "/" + suffix;
}

void publishFeedEvent(const String &commandId, const char *result, unsigned long durationMs, const char *reason = nullptr) {
    if (!mqttClient.connected() || commandId.isEmpty()) return;

    JsonDocument event;
    event["command_id"] = commandId;
    event["result"] = result;
    event["duration_ms"] = durationMs;
    event["at_ms"] = millis();
    if (reason) {
        event["reason"] = reason;
    }
    char payload[256];
    const size_t length = serializeJson(event, payload, sizeof(payload));
    mqttClient.publish(feederTopic("event/feed").c_str(),
                       reinterpret_cast<const uint8_t *>(payload),
                       static_cast<unsigned int>(length), false);
}

void publishControlEvent(const String &commandId, const char *action, const char *result, const char *reason = nullptr) {
    if (!mqttClient.connected() || commandId.isEmpty()) return;

    JsonDocument event;
    event["command_id"] = commandId;
    event["action"] = action;
    event["result"] = result;
    event["sleeping"] = isSleeping;
    event["at_ms"] = millis();
    if (reason) event["reason"] = reason;

    char payload[256];
    const size_t length = serializeJson(event, payload, sizeof(payload));
    mqttClient.publish(feederTopic("event/feed").c_str(),
                       reinterpret_cast<const uint8_t *>(payload),
                       static_cast<unsigned int>(length), false);
}

void publishDeviceStatus(bool retain) {
    publishBleStatus();
    if (!mqttClient.connected()) return;

    JsonDocument status;
    status["online"] = true;
    status["feeding"] = isFeeding;
    status["sleeping"] = isSleeping;
    status["feeder"] = FEEDER_ID;
    status["night_enabled"] = nightSleepEnabled;
    status["night_start"] = formatMinutesHHMM(nightSleepStartMin);
    status["night_end"] = formatMinutesHHMM(nightSleepEndMin);
    status["uptime_ms"] = millis();
    if (!lastRemoteCommandId.isEmpty()) {
        status["command_id"] = lastRemoteCommandId;
        status["last_result"] = lastRemoteCommandResult;
    }
    char payload[384];
    const size_t length = serializeJson(status, payload, sizeof(payload));
    mqttClient.publish(feederTopic("status").c_str(),
                       reinterpret_cast<const uint8_t *>(payload),
                       static_cast<unsigned int>(length), retain);
    lastStatusPublishedAt = millis();
}

void setSleepMode(bool sleeping, bool fromSchedule) {
    if (sleeping && isFeeding) {
        closeGate();
    }
    isSleeping = sleeping;
    sleepBySchedule = sleeping ? fromSchedule : false;
    saveSettingsToPreferences();
    applyWifiPowerPolicy();
    updateStatusLeds();
    Serial.printf("POWER_STATE; sleeping=%s (scheduled=%s)\n",
                  isSleeping ? "true" : "false",
                  sleepBySchedule ? "true" : "false");
    publishDeviceStatus();
}

bool verifyPasscode(const char *provided) {
    if (!provided || provided[0] == '\0') return false;
    return feederPasscode.equals(provided);
}

void executeJsonCommand(const JsonDocument &command, bool fromBle) {
    const char *action = command["action"] | "";
    const String commandId(command["command_id"] | "");

    if (strcmp(action, "auth") == 0) {
        const char *passcode = command["passcode"] | "";
        if (verifyPasscode(passcode)) {
            if (fromBle) publishBleStatus("auth_ok", nullptr);
            else publishControlEvent(commandId, "auth", "completed");
        } else {
            if (fromBle) publishBleStatus("auth_failed", "Invalid feeder passcode.");
            else publishControlEvent(commandId, "auth", "failed", "invalid_passcode");
        }
        return;
    }

    if (strcmp(action, "set_passcode") == 0) {
        const char *currentPasscode = command["current_passcode"] | "";
        const char *newPasscode = command["new_passcode"] | "";
        const size_t newLen = strlen(newPasscode);
        if (!verifyPasscode(currentPasscode)) {
            if (fromBle) publishBleStatus("passcode_failed", "Current feeder passcode did not match.");
            else publishControlEvent(commandId, "set_passcode", "failed", "invalid_passcode");
            return;
        }
        if (newLen < 4 || newLen > 32) {
            if (fromBle) publishBleStatus("passcode_failed", "New passcode must be 4 to 32 characters.");
            else publishControlEvent(commandId, "set_passcode", "failed", "invalid_length");
            return;
        }
        feederPasscode = String(newPasscode);
        saveSettingsToPreferences();
        identifyUntil = millis() + 800;
        Serial.println("PASSCODE_UPDATED; new feeder passcode saved to NVS.");
        if (fromBle) publishBleStatus("passcode_updated", nullptr);
        publishControlEvent(commandId, "set_passcode", "completed");
        return;
    }

    // All remaining actions require matching passcode
    const char *passcode = command["passcode"] | "";
    if (!verifyPasscode(passcode)) {
        Serial.printf("Rejected '%s' command: passcode mismatch.\n", action);
        if (fromBle) {
            publishBleStatus("auth_failed", "Feeder passcode mismatch. Update passcode in Settings.");
        } else if (strcmp(action, "feed") == 0) {
            publishFeedEvent(commandId, "failed", 0, "invalid_passcode");
        } else {
            publishControlEvent(commandId, action, "failed", "invalid_passcode");
        }
        return;
    }

    if (strcmp(action, "identify") == 0) {
        identifyUntil = millis() + IDENTIFY_DURATION_MS;
        updateStatusLeds();
        Serial.println("IDENTIFY_STARTED; blinking feeder LEDs.");
        if (fromBle) publishBleStatus("identify_ok", nullptr);
        else publishControlEvent(commandId, "identify", "completed");
        return;
    }

    if (strcmp(action, "sync_time") == 0) {
        const long epoch = command["epoch"] | 0L;
        if (epoch >= static_cast<long>(VALID_UNIX_TIME)) {
            struct timeval tv;
            tv.tv_sec = static_cast<time_t>(epoch);
            tv.tv_usec = 0;
            settimeofday(&tv, nullptr);
            if (!command["tz_offset_sec"].isNull()) {
                tzOffsetSec = command["tz_offset_sec"].as<long>();
            }
            bleClockSynced = true;
            Serial.printf("TIME_SYNCED; epoch=%ld tz_offset=%ld\n", epoch, tzOffsetSec);
            if (fromBle) publishBleStatus("time_synced", nullptr);
            else publishControlEvent(commandId, "sync_time", "completed");
        }
        return;
    }

    if (strcmp(action, "sync_schedules") == 0) {
        if (command["schedules"].is<JsonArrayConst>()) {
            parseSchedulesArray(command["schedules"].as<JsonArrayConst>());
            saveLocalSchedulesToPreferences();
            Serial.printf("SCHEDULES_SYNCED; count=%u\n", static_cast<unsigned>(localScheduleCount));
            if (fromBle) publishBleStatus("schedules_synced", nullptr);
            else publishControlEvent(commandId, "sync_schedules", "completed");
        }
        return;
    }

    if (strcmp(action, "set_sleep") == 0 || strcmp(action, "sleep") == 0 || strcmp(action, "wake") == 0) {
        if (!command["night_enabled"].isNull()) {
            nightSleepEnabled = command["night_enabled"].as<bool>();
            if (!command["night_start"].isNull()) {
                nightSleepStartMin = parseHHMMToMinutes(command["night_start"] | "19:00", nightSleepStartMin);
            }
            if (!command["night_end"].isNull()) {
                nightSleepEndMin = parseHHMMToMinutes(command["night_end"] | "06:00", nightSleepEndMin);
            }
            nightWindowInitialized = false;
        }

        bool targetSleep = isSleeping;
        if (strcmp(action, "sleep") == 0) {
            targetSleep = true;
        } else if (strcmp(action, "wake") == 0) {
            targetSleep = false;
        } else if (!command["sleeping"].isNull()) {
            targetSleep = command["sleeping"].as<bool>();
        }

        setSleepMode(targetSleep, false);
        if (fromBle) publishBleStatus(targetSleep ? "sleep_enabled" : "sleep_disabled", nullptr);
        else publishControlEvent(commandId, "set_sleep", "completed");
        return;
    }

    if (strcmp(action, "feed") == 0) {
        if (!fromBle && commandId.isEmpty()) return;
        const unsigned long requestedDuration = command["duration_ms"] | 0UL;

        if (!fromBle && commandId == lastRemoteCommandId) {
            const char *result = commandId == activeCommandId ? "started" :
                (lastRemoteCommandResult.isEmpty() ? "completed" : lastRemoteCommandResult.c_str());
            publishFeedEvent(commandId, result, feedDurationMs);
            return;
        }
        if (isSleeping) {
            Serial.println("Feed rejected; feeder is in Eco Sleep mode.");
            if (fromBle) publishBleStatus("sleep_blocked", "Feeder is sleeping. Wake it first.");
            else publishFeedEvent(commandId, "failed", 0, "sleeping");
            return;
        }
        if (isFeeding) {
            if (fromBle) publishBleStatus("busy", "Feeder is already dispensing.");
            else publishFeedEvent(commandId, "failed", 0, "busy");
            return;
        }
        if (requestedDuration == 0 || requestedDuration > MAX_FEED_DURATION_MS) {
            if (fromBle) publishBleStatus("invalid_duration", "Invalid feed duration.");
            else publishFeedEvent(commandId, "failed", 0, "invalid_duration");
            return;
        }

        if (!fromBle) {
            activeCommandId = commandId;
            lastRemoteCommandId = commandId;
            lastRemoteCommandResult = "started";
            lastDispensedMinuteKey = (static_cast<long>(time(nullptr)) + tzOffsetSec) / 60L;
        }
        startFeeding(requestedDuration);
        if (!fromBle) {
            publishFeedEvent(commandId, "started", requestedDuration);
        }
        publishDeviceStatus();
    }
}

void handleMqttMessage(char *topic, byte *payload, unsigned int length) {
    (void)topic;
    JsonDocument command;
    if (deserializeJson(command, payload, length)) return;
    executeJsonCommand(command, false);
}

void processPendingBleCommand() {
    if (!hasBlePendingPayload) return;
    char localCopy[1536];
    portENTER_CRITICAL(&bleMux);
    strncpy(localCopy, blePendingPayload, sizeof(localCopy) - 1);
    localCopy[sizeof(localCopy) - 1] = '\0';
    hasBlePendingPayload = false;
    portEXIT_CRITICAL(&bleMux);

    JsonDocument command;
    if (deserializeJson(command, localCopy)) return;
    executeJsonCommand(command, true);
}

void checkLocalSchedules() {
    if (localScheduleCount == 0 || !isClockReady() || isSleeping || isFeeding) return;

    const time_t localEpoch = time(nullptr) + tzOffsetSec;
    const long minuteKey = static_cast<long>(localEpoch) / 60L;
    if (minuteKey == lastScheduleMinuteKey) return;
    lastScheduleMinuteKey = minuteKey;

    if (minuteKey == lastDispensedMinuteKey) return;

    struct tm localTm;
    gmtime_r(&localEpoch, &localTm);
    const int currentMinute = localTm.tm_hour * 60 + localTm.tm_min;
    const uint8_t todayBit = static_cast<uint8_t>(1 << localTm.tm_wday);

    for (size_t i = 0; i < localScheduleCount; ++i) {
        const LocalSchedule &sched = localSchedules[i];
        if (!sched.active) continue;
        if (sched.minuteOfDay != currentMinute) continue;
        if ((sched.dayMask & todayBit) == 0) continue;

        lastDispensedMinuteKey = minuteKey;
        Serial.printf("LOCAL_SCHEDULE_TRIGGERED; %02d:%02d for %lu ms\n",
                      localTm.tm_hour, localTm.tm_min, static_cast<unsigned long>(sched.durationMs));
        startFeeding(sched.durationMs);
        break;
    }
}

void checkNightSleepSchedule() {
    if (!nightSleepEnabled || !isClockReady()) return;
    const time_t utcNow = time(nullptr);
    if (utcNow < static_cast<time_t>(VALID_UNIX_TIME)) return;

    const long localSec = static_cast<long>(utcNow) + tzOffsetSec;
    const int currentMinute = static_cast<int>(((localSec % 86400L) + 86400L) % 86400L) / 60;
    const bool inWindow = isMinuteInWindow(currentMinute, nightSleepStartMin, nightSleepEndMin);

    if (!nightWindowInitialized) {
        nightWindowInitialized = true;
        lastNightWindowActive = inWindow;
        if (!inWindow && isSleeping && sleepBySchedule) {
            setSleepMode(false, false);
        }
        return;
    }

    if (inWindow && !lastNightWindowActive) {
        lastNightWindowActive = true;
        if (!isSleeping) {
            Serial.println("Entering scheduled Night Eco Sleep window.");
            setSleepMode(true, true);
        }
    } else if (!inWindow && lastNightWindowActive) {
        lastNightWindowActive = false;
        if (isSleeping) {
            Serial.println("Exiting scheduled Night Eco Sleep window; waking feeder.");
            setSleepMode(false, false);
        }
    }
}

void synchronizeClock() {
    Serial.println("Synchronizing clock for MQTT TLS...");
    configTime(0, 0, "pool.ntp.org", "time.google.com");
    for (int attempt = 0; attempt < 20 && time(nullptr) < VALID_UNIX_TIME; ++attempt) {
        updateStatusLeds();
        delay(500);
    }

    const time_t currentTime = time(nullptr);
    mqttClockReady = currentTime >= VALID_UNIX_TIME;
    if (mqttClockReady) {
        Serial.printf("Clock ready for TLS (UTC epoch %lu).\n", static_cast<unsigned long>(currentTime));
    } else {
        Serial.printf("Clock not synchronized yet (UTC epoch %lu); MQTT TLS will wait for NTP.\n",
                      static_cast<unsigned long>(currentTime));
    }
}

void connectMqttIfNeeded() {
    if (WiFi.status() != WL_CONNECTED || mqttClient.connected()) return;
    const unsigned long now = millis();
    if (now - lastMqttAttemptAt < MQTT_RETRY_INTERVAL_MS) return;

    if (!mqttClockReady) {
        const time_t currentTime = time(nullptr);
        mqttClockReady = currentTime >= VALID_UNIX_TIME;
        if (!mqttClockReady) {
            lastMqttAttemptAt = now;
            Serial.printf("Waiting for NTP before MQTT TLS (UTC epoch %lu).\n",
                          static_cast<unsigned long>(currentTime));
            return;
        }
        Serial.printf("Clock became ready for TLS (UTC epoch %lu).\n",
                      static_cast<unsigned long>(currentTime));
    }

    lastMqttAttemptAt = now;

    IPAddress brokerAddress;
    if (WiFi.hostByName(MQTT_HOST, brokerAddress) != 1) {
        Serial.printf("MQTT DNS lookup failed for %s. Check Wi-Fi DNS and broker hostname.\n", MQTT_HOST);
        lastMqttAttemptAt = millis();
        return;
    }
    Serial.printf("MQTT broker DNS: %s -> %s; Wi-Fi RSSI: %d dBm; free heap: %u bytes\n",
                  MQTT_HOST, brokerAddress.toString().c_str(), WiFi.RSSI(), ESP.getFreeHeap());

    const String statusTopic = feederTopic("status");
    const char willPayload[] = "{\"online\":false,\"feeding\":false,\"sleeping\":false}";
    String clientId = "feedsense-" + WiFi.macAddress();
    clientId.replace(":", "");

    if (mqttClient.connect(clientId.c_str(), MQTT_USERNAME, MQTT_PASSWORD,
                           statusTopic.c_str(), 1, true, willPayload, true)) {
        mqttClient.subscribe(feederTopic("cmd/feed").c_str(), 1);
        publishDeviceStatus();
        Serial.println("Connected securely to the FeedSense MQTT broker.");
    } else {
        char tlsError[128] = {};
        const int tlsErrorCode = mqttTlsClient.lastError(tlsError, sizeof(tlsError));
        Serial.printf("MQTT connection failed; state %d; TLS error %d (%s). Retrying in %lu seconds.\n",
                      mqttClient.state(), tlsErrorCode, tlsError,
                      MQTT_RETRY_INTERVAL_MS / 1000);
        lastMqttAttemptAt = millis();
    }
}

void updateStatusLeds() {
    const unsigned long now = millis();

    if (now < identifyUntil) {
        const bool phase = (now / 80UL) % 2 == 0;
        digitalWrite(RED_LED_PIN, phase ? HIGH : LOW);
        digitalWrite(GREEN_LED_PIN, phase ? LOW : HIGH);
        return;
    }

    if (isSleeping) {
        digitalWrite(RED_LED_PIN, LOW);
        digitalWrite(GREEN_LED_PIN, LOW);
        return;
    }

    const unsigned long redPhase = now % RED_BURST_INTERVAL_MS;
    const bool redOn = redPhase < RED_BURST_DURATION_MS &&
                       (redPhase / LED_BLINK_HALF_PERIOD_MS) % 2 == 0;
    const bool greenOn = isFeeding &&
                         (now / LED_BLINK_HALF_PERIOD_MS) % 2 == 0;

    digitalWrite(RED_LED_PIN, redOn ? HIGH : LOW);
    digitalWrite(GREEN_LED_PIN, greenOn ? HIGH : LOW);
}

void closeGate() {
    moveServo(CLOSED_ANGLE, true);
    isFeeding = false;
    updateStatusLeds();
    Serial.println("FEEDING_COMPLETED; gate closed (servo PWM will detach once settled)");
    if (!activeCommandId.isEmpty()) {
        lastRemoteCommandId = activeCommandId;
        lastRemoteCommandResult = "completed";
        publishFeedEvent(activeCommandId, "completed", feedDurationMs);
        activeCommandId = "";
    }
    publishDeviceStatus();
}

void startFeeding(unsigned long durationMs) {
    if (isSleeping) {
        Serial.println("Feeder is in Eco Sleep mode. Wake it before feeding.");
        return;
    }
    if (isFeeding) {
        Serial.println("Already feeding. Wait for the current cycle to finish.");
        return;
    }

    feedDurationMs = durationMs;
    feedingStartedAt = millis();
    isFeeding = true;
    moveServo(OPEN_ANGLE, false);
    updateStatusLeds();
    Serial.printf("FEEDING_STARTED; gate open for %lu ms\n", feedDurationMs);
    publishDeviceStatus();
}

void toggleManualFeeding() {
    if (isFeeding) {
        closeGate();
        Serial.println("Manual feed stopped by button.");
        return;
    }

    isFeeding = true;
    feedDurationMs = 0; // Manual cycle stays open until the next button press.
    moveServo(OPEN_ANGLE, false);
    updateStatusLeds();
    Serial.println("Manual feed started; press the button again to stop.");
    publishDeviceStatus();
}

void checkFeedButton() {
    const unsigned long now = millis();
    const bool reading = digitalRead(FEED_BUTTON_PIN);

    if (reading != lastButtonReading) {
        lastButtonReading = reading;
        buttonStateChangedAt = now;
    }

    if (now - buttonStateChangedAt >= BUTTON_DEBOUNCE_MS && reading != stableButtonState) {
        stableButtonState = reading;
        if (stableButtonState == LOW) {
            buttonPressedAt = now;
            buttonHoldHandled = false;
        } else if (!buttonHoldHandled) {
            if (isSleeping) {
                setSleepMode(false, false);
                identifyUntil = now + 600;
                Serial.println("Feeder woken by physical button.");
            } else {
                toggleManualFeeding();
            }
        }
    }

    if (stableButtonState == LOW && !buttonHoldHandled && now - buttonPressedAt >= PASSCODE_RESET_HOLD_MS) {
        buttonHoldHandled = true;
        feederPasscode = DEFAULT_FEEDER_PASSCODE;
        saveSettingsToPreferences();
        identifyUntil = now + 2000;
        Serial.println("PASSCODE_RESET; feeder passcode restored to default (123456).");
        publishDeviceStatus();
    }
}

void processCommand(String command) {
    command.trim();
    String upper = command;
    upper.toUpperCase();

    if (upper == "FEED") {
        startFeeding(DEFAULT_FEED_DURATION_MS);
    } else if (upper.startsWith("FEED ")) {
        String durationText = command.substring(5);
        durationText.trim();
        char *end = nullptr;
        unsigned long durationMs = strtoul(durationText.c_str(), &end, 10);
        if (durationText.isEmpty() || *end != '\0' || durationMs == 0 || durationMs > MAX_FEED_DURATION_MS) {
            Serial.println("Usage: FEED [duration_ms], from 1 to 60000. Example: FEED 564");
            return;
        }
        startFeeding(durationMs);
    } else if (upper == "SLEEP") {
        setSleepMode(true, false);
    } else if (upper == "WAKE") {
        setSleepMode(false, false);
    } else if (upper == "IDENTIFY") {
        identifyUntil = millis() + IDENTIFY_DURATION_MS;
        Serial.println("Blinking status LEDs to identify feeder.");
    } else if (upper == "RESETPASS") {
        feederPasscode = DEFAULT_FEEDER_PASSCODE;
        saveSettingsToPreferences();
        Serial.println("Passcode reset to default (123456).");
    } else if (upper == "STATUS") {
        Serial.printf("STATUS: %s | SLEEPING: %s | FEEDER_ID: %s\n",
                      isFeeding ? "FEEDING" : "IDLE (gate closed)",
                      isSleeping ? "YES" : "NO",
                      FEEDER_ID);
    } else if (upper == "HELP") {
        Serial.println("Commands: FEED [duration_ms], SLEEP, WAKE, IDENTIFY, RESETPASS, STATUS, HELP");
        Serial.println("Hold physical button 10s to factory-reset feeder passcode to 123456.");
    } else {
        Serial.println("Unknown command. Enter HELP.");
    }
}

void setup() {
    Serial.begin(115200);

    pinMode(GREEN_LED_PIN, OUTPUT);
    pinMode(RED_LED_PIN, OUTPUT);
    pinMode(FEED_BUTTON_PIN, INPUT_PULLUP);
    digitalWrite(GREEN_LED_PIN, LOW);
    digitalWrite(RED_LED_PIN, LOW);

    loadSettingsFromPreferences();
    moveServo(CLOSED_ANGLE, true);
    delay(500);
    updateServoIdlePower();
    beginBluetooth();

    WiFi.mode(WIFI_STA);
    applyWifiPowerPolicy();
    WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
    mqttTlsClient.setCACert(MQTT_ROOT_CA);
    mqttClient.setClient(mqttTlsClient);
    mqttClient.setServer(MQTT_HOST, MQTT_PORT);
    mqttClient.setKeepAlive(30);
    mqttClient.setSocketTimeout(2);
    mqttClient.setCallback(handleMqttMessage);
    mqttClient.setBufferSize(768);
    Serial.print("Connecting to Wi-Fi");
    const unsigned long wifiStartedAt = millis();
    while (WiFi.status() != WL_CONNECTED && millis() - wifiStartedAt < 20000) {
        updateStatusLeds();
        updateServoIdlePower();
        delay(250);
        Serial.print('.');
    }

    if (WiFi.status() == WL_CONNECTED) {
        applyWifiPowerPolicy();
        synchronizeClock();
        ArduinoOTA.setHostname("feedsense-feeder");
        ArduinoOTA
            .onStart([]() {
                if (isFeeding) closeGate();
                Serial.println("OTA update started");
            })
            .onEnd([]() { Serial.println("OTA update complete; rebooting"); })
            .onError([](ota_error_t error) {
                Serial.printf("OTA error [%u]\n", error);
            });
        ArduinoOTA.begin();
        connectMqttIfNeeded();
        Serial.printf("\nOTA ready; IP address: %s; hostname: feedsense-feeder\n",
                      WiFi.localIP().toString().c_str());
    } else {
        Serial.println("\nWi-Fi not connected; serial & BLE commands still work, OTA unavailable.");
    }

    Serial.printf("SMART FISH FEEDER READY (%s)\n", FEEDER_ID);
    Serial.println("Serial: 115200 baud, line ending Newline. Enter HELP for commands.");
}

void loop() {
    updateStatusLeds();
    updateServoIdlePower();
    checkFeedButton();
    processPendingBleCommand();
    checkNightSleepSchedule();
    checkLocalSchedules();

    if (WiFi.status() == WL_CONNECTED) {
        ArduinoOTA.handle();
        connectMqttIfNeeded();
        if (mqttClient.connected()) {
            mqttClient.loop();
            const unsigned long statusInterval = isSleeping
                ? MQTT_STATUS_SLEEP_INTERVAL_MS
                : MQTT_STATUS_AWAKE_INTERVAL_MS;
            if (millis() - lastStatusPublishedAt >= statusInterval) {
                publishDeviceStatus();
            }
        }
    } else if (millis() - lastWifiRetryAt >= WIFI_RETRY_INTERVAL_MS) {
        lastWifiRetryAt = millis();
        WiFi.reconnect();
    }

    while (Serial.available()) {
        char incoming = static_cast<char>(Serial.read());
        if (incoming == '\n' || incoming == '\r') {
            if (serialInput.length() > 0) {
                processCommand(serialInput);
                serialInput = "";
            }
        } else if (serialInput.length() < 64) {
            serialInput += incoming;
        }
    }

    if (isFeeding && feedDurationMs > 0 && millis() - feedingStartedAt >= feedDurationMs) {
        closeGate();
    }
}
