
#include <Arduino.h>
#include <ESP32Servo.h>

#define SERVO_PIN 18

Servo feederServo;

const int STOP_SIGNAL = 1490;
const int OPEN_SIGNAL = 1000;
const unsigned long DISPENSE_DURATION = 3000;

bool isFeeding = false;
unsigned long feedingStartTime = 0;

String serialInput;

void startFeeding() {
    if (isFeeding) {
        Serial.println("Feeding already in progress.");
        return;
    }

    isFeeding = true;
    feedingStartTime = millis();

    feederServo.writeMicroseconds(OPEN_SIGNAL);

    Serial.println("FEEDING_STARTED");
}

void stopFeeding() {
    feederServo.writeMicroseconds(STOP_SIGNAL);

    isFeeding = false;

    Serial.println("FEEDING_COMPLETED");
}

void processCommand(String command) {
    command.trim();
    command.toUpperCase();

    if (command == "FEED") {
        startFeeding();
    } else if (command == "STATUS") {
        Serial.println(isFeeding ? "STATUS: FEEDING" : "STATUS: IDLE");
    } else if (command == "HELP") {
        Serial.println("Available commands: FEED, STATUS, HELP");
    } else {
        Serial.println("Unknown command. Enter HELP.");
    }
}

void setup() {
    Serial.begin(115200);

    feederServo.setPeriodHertz(50);
    feederServo.attach(SERVO_PIN, 500, 2400);
    feederServo.writeMicroseconds(STOP_SIGNAL);

    delay(500);

    Serial.println("SMART FISH FEEDING SYSTEM");
    Serial.println("ESP32 FEEDER READY");
    Serial.println("Enter HELP for available commands.");
}

void loop() {
    while (Serial.available()) {
        char incoming = Serial.read();

        if (incoming == '\n' || incoming == '\r') {
            if (serialInput.length() > 0) {
                processCommand(serialInput);
                serialInput = "";
            }
        } else if (serialInput.length() < 50) {
            serialInput += incoming;
        }
    }

    if (isFeeding && millis() - feedingStartTime >= DISPENSE_DURATION) {
        stopFeeding();
    }
}
