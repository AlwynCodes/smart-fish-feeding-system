package com.feedsense.mobile;

import android.Manifest;
import android.app.Activity;
import android.app.AlertDialog;
import android.bluetooth.BluetoothAdapter;
import android.bluetooth.BluetoothDevice;
import android.bluetooth.BluetoothGatt;
import android.bluetooth.BluetoothGattCallback;
import android.bluetooth.BluetoothGattCharacteristic;
import android.bluetooth.BluetoothGattDescriptor;
import android.bluetooth.BluetoothManager;
import android.bluetooth.BluetoothProfile;
import android.bluetooth.BluetoothStatusCodes;
import android.bluetooth.le.BluetoothLeScanner;
import android.bluetooth.le.ScanCallback;
import android.bluetooth.le.ScanFilter;
import android.bluetooth.le.ScanResult;
import android.bluetooth.le.ScanSettings;
import android.content.Context;
import android.content.pm.PackageManager;
import android.os.Build;
import android.os.Bundle;
import android.os.Handler;
import android.os.Looper;
import android.os.ParcelUuid;
import android.webkit.JavascriptInterface;
import android.webkit.WebChromeClient;
import android.webkit.WebResourceRequest;
import android.webkit.WebView;
import android.webkit.WebViewClient;
import android.widget.Toast;

import org.json.JSONObject;

import java.nio.charset.StandardCharsets;
import java.util.ArrayList;
import java.util.Collections;
import java.util.LinkedHashMap;
import java.util.List;
import java.util.Map;
import java.util.UUID;

public final class MainActivity extends Activity {
    private static final UUID SERVICE_UUID = UUID.fromString("8d2f5a10-4c71-4f59-9e31-1b2e3d4c5a60");
    private static final UUID COMMAND_UUID = UUID.fromString("8d2f5a11-4c71-4f59-9e31-1b2e3d4c5a60");
    private static final UUID STATUS_UUID = UUID.fromString("8d2f5a12-4c71-4f59-9e31-1b2e3d4c5a60");
    private static final UUID CCCD_UUID = UUID.fromString("00002902-0000-1000-8000-00805f9b34fb");
    private static final int PERMISSION_REQUEST = 71;
    private static final int SCAN_SECONDS = 4;

    private final Handler handler = new Handler(Looper.getMainLooper());
    private final Map<String, BluetoothDevice> foundDevices = new LinkedHashMap<>();
    private final Map<String, String> foundNames = new LinkedHashMap<>();
    private WebView webView;
    private BluetoothAdapter bluetoothAdapter;
    private BluetoothLeScanner scanner;
    private BluetoothGatt gatt;
    private BluetoothGattCharacteristic commandCharacteristic;
    private BluetoothGattCharacteristic statusCharacteristic;
    private volatile boolean bleConnected = false;
    private volatile String feederPasscode = "123456";
    private boolean scanActive = false;

    @Override protected void onCreate(Bundle state) {
        super.onCreate(state);
        webView = new WebView(this);
        webView.getSettings().setJavaScriptEnabled(true);
        webView.getSettings().setDomStorageEnabled(true);
        webView.setWebChromeClient(new WebChromeClient());
        webView.setWebViewClient(new WebViewClient() {
            @Override public boolean shouldOverrideUrlLoading(WebView view, WebResourceRequest request) {
                return !isAllowedUrl(request.getUrl().toString());
            }
        });
        webView.addJavascriptInterface(new FeedSenseBluetooth(), "FeedSenseBluetooth");
        setContentView(webView);
        BluetoothManager manager = (BluetoothManager) getSystemService(Context.BLUETOOTH_SERVICE);
        bluetoothAdapter = manager == null ? null : manager.getAdapter();
        webView.loadUrl(BuildConfig.WEB_APP_URL);
    }

    private boolean isAllowedUrl(String value) {
        try {
            android.net.Uri base = android.net.Uri.parse(BuildConfig.WEB_APP_URL);
            android.net.Uri candidate = android.net.Uri.parse(value);
            return base.getScheme().equals(candidate.getScheme()) && base.getHost().equals(candidate.getHost());
        } catch (Exception ignored) { return false; }
    }

    private String[] requiredPermissions() {
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.S) {
            return new String[]{Manifest.permission.BLUETOOTH_SCAN, Manifest.permission.BLUETOOTH_CONNECT};
        }
        return new String[]{Manifest.permission.ACCESS_FINE_LOCATION};
    }

    private boolean hasPermissions() {
        for (String permission : requiredPermissions()) {
            if (checkSelfPermission(permission) != PackageManager.PERMISSION_GRANTED) return false;
        }
        return true;
    }

    private void beginConnect() {
        if (!hasPermissions()) { requestPermissions(requiredPermissions(), PERMISSION_REQUEST); return; }
        if (bluetoothAdapter == null || !bluetoothAdapter.isEnabled()) {
            showMessage("Turn on Bluetooth, then tap Connect to feeder again."); return;
        }
        scanner = bluetoothAdapter.getBluetoothLeScanner();
        if (scanner == null) { showMessage("Bluetooth scanning is unavailable on this phone."); return; }
        foundDevices.clear();
        foundNames.clear();
        scanActive = true;
        ScanFilter filter = new ScanFilter.Builder().setServiceUuid(new ParcelUuid(SERVICE_UUID)).build();
        ScanSettings settings = new ScanSettings.Builder().setScanMode(ScanSettings.SCAN_MODE_LOW_LATENCY).build();
        scanner.startScan(Collections.singletonList(filter), settings, scanCallback);
        showMessage("Scanning nearby FeedSense feeders…");
        handler.postDelayed(this::finishScan, SCAN_SECONDS * 1000L);
    }

    private final ScanCallback scanCallback = new ScanCallback() {
        @Override public void onScanResult(int callbackType, ScanResult result) {
            BluetoothDevice device = result.getDevice();
            foundDevices.put(device.getAddress(), device);
            String advertisedName = result.getScanRecord() == null ? null : result.getScanRecord().getDeviceName();
            if (advertisedName == null || advertisedName.isEmpty()) {
                advertisedName = device.getName();
            }
            if (advertisedName != null && !advertisedName.isEmpty()) {
                foundNames.put(device.getAddress(), advertisedName);
            }
        }
        @Override public void onScanFailed(int errorCode) {
            scanActive = false;
            showMessage("Bluetooth scan failed (" + errorCode + "). Check Bluetooth permissions.");
        }
    };

    private void finishScan() {
        if (!scanActive) return;
        if (scanner != null) scanner.stopScan(scanCallback);
        scanActive = false;
        if (foundDevices.isEmpty()) { showMessage("No FeedSense feeder found. Keep it powered nearby and try again."); return; }
        List<BluetoothDevice> devices = new ArrayList<>(foundDevices.values());
        String[] labels = new String[devices.size()];
        for (int i = 0; i < devices.size(); i++) {
            BluetoothDevice device = devices.get(i);
            String name = foundNames.get(device.getAddress());
            if (name == null || name.isEmpty()) name = device.getName();
            labels[i] = (name == null ? "FeedSense Feeder" : name) + " · " + device.getAddress();
        }
        new AlertDialog.Builder(this).setTitle("Choose your feeder")
                .setItems(labels, (dialog, which) -> connectDevice(devices.get(which)))
                .setNegativeButton("Cancel", null)
                .show();
    }

    private void connectDevice(BluetoothDevice device) {
        disconnectGatt();
        gatt = device.connectGatt(this, false, gattCallback, BluetoothDevice.TRANSPORT_LE);
    }

    private final BluetoothGattCallback gattCallback = new BluetoothGattCallback() {
        @Override public void onConnectionStateChange(BluetoothGatt connection, int status, int newState) {
            if (newState == BluetoothProfile.STATE_CONNECTED && status == BluetoothGatt.GATT_SUCCESS) {
                if (!connection.requestMtu(256)) {
                    connection.discoverServices();
                }
            } else if (newState == BluetoothProfile.STATE_DISCONNECTED) {
                bleConnected = false;
                commandCharacteristic = null;
                statusCharacteristic = null;
                emitBleStatus("{\"online\":false,\"feeding\":false,\"sleeping\":false}");
                connection.close();
                if (gatt == connection) gatt = null;
            }
        }

        @Override public void onMtuChanged(BluetoothGatt connection, int mtu, int status) {
            connection.discoverServices();
        }

        @Override public void onServicesDiscovered(BluetoothGatt connection, int status) {
            if (status != BluetoothGatt.GATT_SUCCESS) return;
            android.bluetooth.BluetoothGattService service = connection.getService(SERVICE_UUID);
            if (service == null) { showMessage("This device does not have the FeedSense Bluetooth service."); return; }
            commandCharacteristic = service.getCharacteristic(COMMAND_UUID);
            statusCharacteristic = service.getCharacteristic(STATUS_UUID);
            bleConnected = commandCharacteristic != null && statusCharacteristic != null;
            if (bleConnected) {
                connection.setCharacteristicNotification(statusCharacteristic, true);
                BluetoothGattDescriptor descriptor = statusCharacteristic.getDescriptor(CCCD_UUID);
                if (descriptor != null) {
                    descriptor.setValue(BluetoothGattDescriptor.ENABLE_NOTIFICATION_VALUE);
                    connection.writeDescriptor(descriptor);
                } else {
                    connection.readCharacteristic(statusCharacteristic);
                }
                showMessage("Connected to FeedSense over Bluetooth.");
                handler.postDelayed(() -> {
                    if (bleConnected && gatt != null && statusCharacteristic != null) {
                        gatt.readCharacteristic(statusCharacteristic);
                    }
                }, 250L);
                handler.postDelayed(MainActivity.this::sendAuthHandshake, 550L);
            }
        }

        @Override public void onCharacteristicRead(BluetoothGatt connection, BluetoothGattCharacteristic characteristic, int status) {
            if (status == BluetoothGatt.GATT_SUCCESS && STATUS_UUID.equals(characteristic.getUuid())) {
                emitBleStatus(new String(characteristic.getValue(), StandardCharsets.UTF_8));
            }
        }

        @Override public void onCharacteristicChanged(BluetoothGatt connection, BluetoothGattCharacteristic characteristic) {
            if (STATUS_UUID.equals(characteristic.getUuid())) emitBleStatus(new String(characteristic.getValue(), StandardCharsets.UTF_8));
        }
    };

    private void sendAuthHandshake() {
        try {
            JSONObject auth = new JSONObject();
            auth.put("action", "auth");
            auth.put("passcode", feederPasscode);
            writeRawJson(auth.toString());
        } catch (Exception ignored) {}
    }

    private void writeRawJson(String jsonPayload) {
        BluetoothGatt connection = gatt;
        BluetoothGattCharacteristic characteristic = commandCharacteristic;
        if (!bleConnected || connection == null || characteristic == null) { showMessage("Connect to the feeder first."); return; }
        try {
            byte[] payload = jsonPayload.getBytes(StandardCharsets.UTF_8);
            characteristic.setWriteType(BluetoothGattCharacteristic.WRITE_TYPE_DEFAULT);
            boolean started;
            if (Build.VERSION.SDK_INT >= 33) {
                started = connection.writeCharacteristic(characteristic, payload, BluetoothGattCharacteristic.WRITE_TYPE_DEFAULT)
                        == BluetoothStatusCodes.SUCCESS;
            } else {
                characteristic.setValue(payload);
                started = connection.writeCharacteristic(characteristic);
            }
            if (!started) showMessage("Could not send the Bluetooth command. Try again.");
        } catch (Exception ignored) { showMessage("Could not prepare the Bluetooth command."); }
    }

    private void writeFeed(int durationMs, String passcode) {
        try {
            JSONObject command = new JSONObject();
            command.put("action", "feed");
            command.put("duration_ms", Math.max(100, Math.min(60000, durationMs)));
            command.put("passcode", (passcode == null || passcode.isEmpty()) ? feederPasscode : passcode);
            writeRawJson(command.toString());
        } catch (Exception ignored) { showMessage("Could not prepare the Bluetooth feed command."); }
    }

    private void emitBleStatus(String json) {
        runOnUiThread(() -> {
            if (webView == null) return;
            String safeJson = JSONObject.quote(json);
            webView.evaluateJavascript("window.dispatchEvent(new CustomEvent('feedsense-ble-status',{detail:JSON.parse(" + safeJson + ")}));", null);
        });
    }

    private void showMessage(String message) { runOnUiThread(() -> Toast.makeText(this, message, Toast.LENGTH_SHORT).show()); }

    private void disconnectGatt() {
        bleConnected = false;
        if (gatt != null) { gatt.disconnect(); gatt.close(); gatt = null; }
        commandCharacteristic = null;
        statusCharacteristic = null;
    }

    @Override public void onRequestPermissionsResult(int requestCode, String[] permissions, int[] results) {
        super.onRequestPermissionsResult(requestCode, permissions, results);
        if (requestCode == PERMISSION_REQUEST) {
            boolean granted = results.length > 0;
            for (int result : results) granted &= result == PackageManager.PERMISSION_GRANTED;
            if (granted) beginConnect(); else showMessage("Bluetooth permissions are needed to find the feeder.");
        }
    }

    @Override public void onBackPressed() {
        if (webView != null && webView.canGoBack()) webView.goBack(); else super.onBackPressed();
    }

    @Override protected void onDestroy() {
        if (scanActive && scanner != null) scanner.stopScan(scanCallback);
        disconnectGatt();
        if (webView != null) { webView.removeJavascriptInterface("FeedSenseBluetooth"); webView.destroy(); }
        super.onDestroy();
    }

    public final class FeedSenseBluetooth {
        @JavascriptInterface public void connect() { runOnUiThread(MainActivity.this::beginConnect); }
        @JavascriptInterface public boolean isConnected() { return bleConnected; }
        @JavascriptInterface public void setPasscode(String passcode) {
            feederPasscode = (passcode == null || passcode.isEmpty()) ? "123456" : passcode;
        }
        @JavascriptInterface public void sendCommand(String jsonPayload) {
            runOnUiThread(() -> writeRawJson(jsonPayload));
        }
        @JavascriptInterface public void feed(int durationMs) {
            runOnUiThread(() -> writeFeed(durationMs, feederPasscode));
        }
        @JavascriptInterface public void feed(int durationMs, String passcode) {
            runOnUiThread(() -> writeFeed(durationMs, passcode));
        }
        @JavascriptInterface public void disconnect() { runOnUiThread(MainActivity.this::disconnectGatt); }
    }
}
