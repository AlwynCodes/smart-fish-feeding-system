#include <Arduino.h>
#include <ESP32Servo.h>
#include <WiFi.h>
#include <ArduinoOTA.h>

#if __has_include("secrets.h")
#include "secrets.h"    
#else
// Keep serial feeding available when local Wi-Fi credentials are not configured.
#ifndef WIFI_SSID
#define WIFI_SSID ""
#endif
#ifndef WIFI_PASSWORD
#define WIFI_PASSWORD ""
#endif
#endif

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

Servo feederServo;
bool isFeeding = false;
unsigned long feedingStartedAt = 0;
unsigned long feedDurationMs = DEFAULT_FEED_DURATION_MS;
String serialInput;
bool lastButtonReading = HIGH;
bool stableButtonState = HIGH;
unsigned long buttonStateChangedAt = 0;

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

    WiFi.mode(WIFI_STA);
    WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
    Serial.print("Connecting to Wi-Fi");
    const unsigned long wifiStartedAt = millis();
    while (WiFi.status() != WL_CONNECTED && millis() - wifiStartedAt < 20000) {
        updateStatusLeds();
        delay(250);
        Serial.print('.');
    }

    if (WiFi.status() == WL_CONNECTED) {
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

    if (WiFi.status() == WL_CONNECTED) {
        ArduinoOTA.handle();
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
