#include <Arduino.h>
#include <ArduinoJson.h>
#include <ESP32Servo.h>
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
#include <cstring>

// SG90 positional servo on the feeder gate. Adjust these angles to match the
// actual closed/open positions of the mechanism without forcing the linkage.
constexpr int SERVO_PIN = 18;
constexpr int GREEN_LED_PIN = 25; // On only while the feeder is dispensing
constexpr int RED_LED_PIN = 26;   // On while the controller is ready
constexpr int FEED_BUTTON_PIN = 27; // Button from GPIO to GND, active-low
constexpr unsigned long BUTTON_DEBOUNCE_MS = 50;
constexpr unsigned long RED_BURST_INTERVAL_MS = 3000;
constexpr unsigned long LED_BLINK_HALF_PERIOD_MS = 100;
constexpr unsigned long RED_BURST_DURATION_MS = 600;
constexpr int CLOSED_ANGLE = 0;
constexpr int OPEN_ANGLE = 90;
constexpr unsigned long DEFAULT_FEED_DURATION_MS = 2000;
constexpr unsigned long MAX_FEED_DURATION_MS = 60000;
constexpr char MQTT_HOST[] = "g34c039c.ala.asia-southeast1.emqxsl.com";
constexpr uint16_t MQTT_PORT = 8883;
constexpr char FEEDER_ID[] = "pond-feeder-01";
constexpr unsigned long MQTT_RETRY_INTERVAL_MS = 30000;
constexpr unsigned long MQTT_STATUS_INTERVAL_MS = 15000;
constexpr unsigned long WIFI_RETRY_INTERVAL_MS = 5000;
constexpr unsigned long VALID_UNIX_TIME = 1700000000UL;
constexpr char BLE_SERVICE_UUID[] = "8d2f5a10-4c71-4f59-9e31-1b2e3d4c5a60";
constexpr char BLE_COMMAND_UUID[] = "8d2f5a11-4c71-4f59-9e31-1b2e3d4c5a60";
constexpr char BLE_STATUS_UUID[] = "8d2f5a12-4c71-4f59-9e31-1b2e3d4c5a60";

Servo feederServo;
WiFiClientSecure mqttTlsClient;
WiFiClient mqttPlainClient;
PubSubClient mqttClient(mqttPlainClient);
bool isFeeding = false;
bool mqttClockReady = false;
BLECharacteristic *bleStatusCharacteristic = nullptr;
volatile unsigned long blePendingFeedDuration = 0;
unsigned long feedingStartedAt = 0;
unsigned long feedDurationMs = DEFAULT_FEED_DURATION_MS;
unsigned long lastMqttAttemptAt = 0;
unsigned long lastStatusPublishedAt = 0;
unsigned long lastWifiRetryAt = 0;
String activeCommandId;
String lastRemoteCommandId;
String lastRemoteCommandResult;
String serialInput;
bool lastButtonReading = HIGH;
bool stableButtonState = HIGH;
unsigned long buttonStateChangedAt = 0;

void updateStatusLeds();
void startFeeding(unsigned long durationMs);

void publishBleStatus() {
    if (!bleStatusCharacteristic) return;
    StaticJsonDocument<192> status;
    status["online"] = true;
    status["feeding"] = isFeeding;
    status["feeder"] = FEEDER_ID;
    char payload[192];
    const size_t length = serializeJson(status, payload, sizeof(payload));
    bleStatusCharacteristic->setValue(reinterpret_cast<uint8_t *>(payload), length);
    bleStatusCharacteristic->notify();
}

class FeedSenseBleCommand final : public BLECharacteristicCallbacks {
    void onWrite(BLECharacteristic *characteristic) override {
        const std::string value = characteristic->getValue();
        StaticJsonDocument<192> command;
        if (deserializeJson(command, value)) return;
        if (strcmp(command["action"] | "", "feed") != 0) return;
        const unsigned long duration = command["duration_ms"] | 0UL;
        if (duration == 0 || duration > MAX_FEED_DURATION_MS) return;
        blePendingFeedDuration = duration;
    }
};

void beginBluetooth() {
    BLEDevice::init("FeedSense Feeder");
    BLEServer *server = BLEDevice::createServer();
    BLEService *service = server->createService(BLE_SERVICE_UUID);
    BLECharacteristic *command = service->createCharacteristic(
        BLE_COMMAND_UUID, NIMBLE_PROPERTY::WRITE | NIMBLE_PROPERTY::WRITE_NR);
    command->setCallbacks(new FeedSenseBleCommand());
    bleStatusCharacteristic = service->createCharacteristic(
        BLE_STATUS_UUID, NIMBLE_PROPERTY::READ | NIMBLE_PROPERTY::NOTIFY);
    bleStatusCharacteristic->setValue("{\"online\":true,\"feeding\":false}");
    service->start();
    BLEAdvertising *advertising = BLEDevice::getAdvertising();
    advertising->addServiceUUID(BLE_SERVICE_UUID);
    advertising->setScanResponse(true);
    advertising->start();
    Serial.println("Bluetooth ready; advertise name: FeedSense Feeder");
}

String feederTopic(const char *suffix) {
    return String("feedsense/") + FEEDER_ID + "/" + suffix;
}

void publishFeedEvent(const String &commandId, const char *result, unsigned long durationMs) {
    if (!mqttClient.connected() || commandId.isEmpty()) return;

    StaticJsonDocument<192> event;
    event["command_id"] = commandId;
    event["result"] = result;
    event["duration_ms"] = durationMs;
    event["at_ms"] = millis();
    char payload[192];
    const size_t length = serializeJson(event, payload, sizeof(payload));
    mqttClient.publish(feederTopic("event/feed").c_str(),
                       reinterpret_cast<const uint8_t *>(payload),
                       static_cast<unsigned int>(length), false);
}

void publishDeviceStatus(bool retain = true) {
    publishBleStatus();
    if (!mqttClient.connected()) return;

    StaticJsonDocument<256> status;
    status["online"] = true;
    status["feeding"] = isFeeding;
    status["uptime_ms"] = millis();
    if (!lastRemoteCommandId.isEmpty()) {
        status["command_id"] = lastRemoteCommandId;
        status["last_result"] = lastRemoteCommandResult;
    }
    char payload[256];
    const size_t length = serializeJson(status, payload, sizeof(payload));
    mqttClient.publish(feederTopic("status").c_str(),
                       reinterpret_cast<const uint8_t *>(payload),
                       static_cast<unsigned int>(length), retain);
    lastStatusPublishedAt = millis();
}

void handleMqttMessage(char *topic, byte *payload, unsigned int length) {
    (void)topic;
    StaticJsonDocument<256> command;
    if (deserializeJson(command, payload, length)) return;

    const char *action = command["action"] | "";
    const char *commandIdValue = command["command_id"] | "";
    if (strcmp(action, "feed") != 0 || commandIdValue[0] == '\0') return;

    const String commandId(commandIdValue);
    const unsigned long requestedDuration = command["duration_ms"] | 0UL;
    if (commandId == lastRemoteCommandId) {
        const char *result = commandId == activeCommandId ? "started" :
            (lastRemoteCommandResult.isEmpty() ? "completed" : lastRemoteCommandResult.c_str());
        publishFeedEvent(commandId, result, feedDurationMs);
        return;
    }
    if (isFeeding) {
        publishFeedEvent(commandId, "failed", 0);
        return;
    }
    if (requestedDuration == 0 || requestedDuration > MAX_FEED_DURATION_MS) {
        publishFeedEvent(commandId, "failed", 0);
        return;
    }

    activeCommandId = commandId;
    lastRemoteCommandId = commandId;
    lastRemoteCommandResult = "started";
    startFeeding(requestedDuration);
    publishFeedEvent(commandId, "started", requestedDuration);
    publishDeviceStatus();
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
    const char willPayload[] = "{\"online\":false,\"feeding\":false}";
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
        // Start the backoff after the blocking TLS attempt finishes. Otherwise a
        // slow handshake can consume the whole interval and trigger an immediate retry.
        lastMqttAttemptAt = millis();
    }
}

void updateStatusLeds() {
    const unsigned long now = millis();
    const unsigned long redPhase = now % RED_BURST_INTERVAL_MS;
    const bool redOn = redPhase < RED_BURST_DURATION_MS &&
                       (redPhase / LED_BLINK_HALF_PERIOD_MS) % 2 == 0;
    const bool greenOn = isFeeding &&
                         (now / LED_BLINK_HALF_PERIOD_MS) % 2 == 0;

    digitalWrite(RED_LED_PIN, redOn ? HIGH : LOW);
    digitalWrite(GREEN_LED_PIN, greenOn ? HIGH : LOW);
}

void closeGate() {
    feederServo.write(CLOSED_ANGLE);
    isFeeding = false;
    updateStatusLeds();
    Serial.println("FEEDING_COMPLETED; gate closed");
    if (!activeCommandId.isEmpty()) {
        lastRemoteCommandId = activeCommandId;
        lastRemoteCommandResult = "completed";
        publishFeedEvent(activeCommandId, "completed", feedDurationMs);
        activeCommandId = "";
    }
    publishDeviceStatus();
    publishBleStatus();
}

void startFeeding(unsigned long durationMs) {
    if (isFeeding) {
        Serial.println("Already feeding. Wait for the current cycle to finish.");
        return;
    }

    feedDurationMs = durationMs;
    feedingStartedAt = millis();
    isFeeding = true;
    feederServo.write(OPEN_ANGLE);
    updateStatusLeds();
    Serial.printf("FEEDING_STARTED; gate open for %lu ms\n", feedDurationMs);
    publishDeviceStatus();
    publishBleStatus();
}

void toggleManualFeeding() {
    if (isFeeding) {
        closeGate();
        Serial.println("Manual feed stopped by button.");
        return;
    }

    isFeeding = true;
    feedDurationMs = 0; // Manual cycle stays open until the next button press.
    feederServo.write(OPEN_ANGLE);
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
            toggleManualFeeding();
        }
    }
}

void processCommand(String command) {
    command.trim();
    command.toUpperCase();

    if (command == "FEED") {
        startFeeding(DEFAULT_FEED_DURATION_MS);
    } else if (command.startsWith("FEED ")) {
        String durationText = command.substring(5);
        durationText.trim();
        char *end = nullptr;
        unsigned long durationMs = strtoul(durationText.c_str(), &end, 10);
        if (durationText.isEmpty() || *end != '\0' || durationMs == 0 || durationMs > MAX_FEED_DURATION_MS) {
            Serial.println("Usage: FEED [duration_ms], from 1 to 60000. Example: FEED 3000");
            return;
        }
        startFeeding(durationMs);
    } else if (command == "STATUS") {
        Serial.println(isFeeding ? "STATUS: FEEDING" : "STATUS: IDLE (gate closed)");
    } else if (command == "HELP") {
        Serial.println("Commands: FEED [duration_ms], STATUS, HELP");
        Serial.println("Example: FEED 3000 opens the gate for 3 seconds, then closes it.");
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

    feederServo.setPeriodHertz(50);
    feederServo.attach(SERVO_PIN, 500, 2400);
    feederServo.write(CLOSED_ANGLE);
    delay(500);
    beginBluetooth();

    WiFi.mode(WIFI_STA);
    WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
    mqttTlsClient.setCACert(MQTT_ROOT_CA);
    mqttClient.setClient(mqttTlsClient);
    mqttClient.setServer(MQTT_HOST, MQTT_PORT);
    mqttClient.setKeepAlive(30);
    mqttClient.setSocketTimeout(2);
    mqttClient.setCallback(handleMqttMessage);
    mqttClient.setBufferSize(512);
    Serial.print("Connecting to Wi-Fi");
    const unsigned long wifiStartedAt = millis();
    while (WiFi.status() != WL_CONNECTED && millis() - wifiStartedAt < 20000) {
        updateStatusLeds();
        delay(250);
        Serial.print('.');
    }

    if (WiFi.status() == WL_CONNECTED) {
        synchronizeClock();
        ArduinoOTA.setHostname("feedsense-feeder");
        ArduinoOTA
            .onStart([]() {
                // Always leave the gate closed during firmware updates.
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
        Serial.println("\nWi-Fi not connected; serial commands still work, OTA unavailable.");
    }

    Serial.println("SMART FISH FEEDER READY");
    Serial.println("Serial: 115200 baud, line ending Newline");
    Serial.println("Enter HELP for commands.");
}

void loop() {
    updateStatusLeds();
    checkFeedButton();

    const unsigned long bleDuration = blePendingFeedDuration;
    if (bleDuration > 0) {
        blePendingFeedDuration = 0;
        if (isFeeding) {
            Serial.println("Bluetooth feed rejected; feeder is already active.");
        } else {
            Serial.printf("Bluetooth feed command received for %lu ms.\n", bleDuration);
            startFeeding(bleDuration);
        }
    }

    if (WiFi.status() == WL_CONNECTED) {
        ArduinoOTA.handle();
        connectMqttIfNeeded();
        if (mqttClient.connected()) {
            mqttClient.loop();
            if (millis() - lastStatusPublishedAt >= MQTT_STATUS_INTERVAL_MS) {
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
        } else if (serialInput.length() < 50) {
            serialInput += incoming;
        }
    }

    if (isFeeding && feedDurationMs > 0 && millis() - feedingStartedAt >= feedDurationMs) {
        closeGate();
    }
}
