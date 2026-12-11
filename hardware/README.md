# ESP32 feeder wiring and serial test

## Wiring (ESP32 DevKit + SG90)

| SG90 lead | Connect to |
| --- | --- |
| Signal (usually orange/yellow) | ESP32 GPIO 18 |
| V+ (usually red) | Regulated 5 V supply |
| Ground (usually brown/black) | Supply ground and ESP32 GND |

### LEDs

Use a **220–330 Ω resistor in series with each LED**:

| Indicator | ESP32 connection | Meaning |
| --- | --- | --- |
| Green LED anode (long leg) through resistor | GPIO 25 | Fast blink while feed gate is open / feeding |
| Red LED anode (long leg) through resistor | GPIO 26 | Three fast blinks every 3 seconds while the controller is on |
| Both LED cathodes (short leg/flat side) | GND | Shared ground |

### Open/closed position switches

Install a normally-open microswitch at each gate endpoint. Connect the closed
switch between **GPIO 32** and **GND**, and the open switch between **GPIO 33**
and **GND**. The firmware uses `INPUT_PULLUP`, so each switch reads LOW when
the gate reaches its endpoint; no external resistor is needed.

The servo opens to **80 degrees** and seeks either endpoint for up to **5
seconds**. If the closed switch has not activated after **1 second**, the
firmware commands a full reverse to the 80-degree open position. Once the open
switch confirms that position, it commands closed again. This repeats until
the closed switch activates or the 5-second limit expires, when the servo
detaches. The open movement also stops when its endpoint switch activates or
the 5-second limit expires. Mount and test both switches with the feed
removed, and ensure the gate/linkage cannot jam against the servo.

### Offline manual feed button

Connect a normally-open push button between **GPIO 27** and **GND**. The
firmware uses `INPUT_PULLUP`, so no external resistor is needed. Press once to
open the gate and start feeding; press again to close the gate and stop. The
button cycle has no automatic timeout, so the feeder remains open until the
second press or a reset. The servo still stops driving once the open switch
confirms the endpoint (or after the 10-second movement limit). The button
works without Wi-Fi. The existing serial `FEED [duration_ms]` command remains
timed.

Each LED must have its own resistor. The pins are 3.3 V GPIO outputs. The red
LED indicates that the controller is running, not Wi-Fi/OTA connectivity; the
Serial Monitor reports whether OTA became available. Blink timing is handled
without blocking the feed cycle.

Use a regulated 5 V supply that can provide the servo's startup/stall current.
Connect the external supply ground to ESP32 GND so the signal has a common
reference. Do not connect the servo's 5 V lead to ESP32 3V3. Secure the servo
and gate before powering it; keep the linkage clear so it cannot jam. Wire
colors can vary, so confirm the lead labels for your servo.

## Upload and command

Open `hardware/firmware` in PlatformIO, build/upload to an ESP32 DevKit, then
open its Serial Monitor at **115200 baud** with **Newline** line ending. Type:

```text
HELP
FEED
FEED 3000
STATUS
```

`FEED` opens the gate for 3000 ms, then returns the servo to the closed angle.
`FEED 3000` does the same with an explicit 3-second duration. Durations from 1
to 60000 ms are accepted. `STATUS` reports whether a cycle is running.

The firmware starts with `CLOSED_ANGLE = 0` and `OPEN_ANGLE = 80` in
`firmware/src/main.cpp`. Adjust these to match your feeder gate, testing with
the feed removed first. An SG90 is a positional servo: it moves to an angle and
holds there; the open duration controls how long the gate stays open, not how
many rotations it makes. If your hardware is a continuous-rotation servo, this
angle-based sketch needs different calibration and timing.

## OTA firmware upload

Copy `firmware/src/secrets.example.h` to `firmware/src/secrets.h`, then set
`WIFI_SSID` and `WIFI_PASSWORD` there for the ESP32's 2.4 GHz Wi-Fi network.
`secrets.h` is ignored by Git and must stay local. Then flash once over USB.
Open Serial Monitor and note
the IP printed after `OTA ready`. The computer running PlatformIO must be on
the same local network. In a PlatformIO terminal, upload subsequent builds
over Wi-Fi with:

```text
pio run -e esp32dev_ota -t upload --upload-port <ESP32-IP>
```

Replace `<ESP32-IP>` with the address shown in Serial Monitor, for example
`192.168.1.42`. If Wi-Fi credentials are unset or the ESP32 cannot join Wi-Fi,
serial feeding commands still work, but OTA is unavailable. Keep the gate
mechanically clear during an update; OTA closes it if a feed cycle is active.
