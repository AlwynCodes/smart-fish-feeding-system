(() => {
    const page = document.body;
    const greeting = document.querySelector('#time-greeting');
    if (greeting) {
        const hour = new Date().getHours();
        greeting.textContent = hour < 12 ? 'Good morning,' : hour < 17 ? 'Good afternoon,' : 'Good evening,';
    }

    const bootstrapNode = document.querySelector('#feedsense-bootstrap');
    const bootstrap = bootstrapNode ? JSON.parse(bootstrapNode.textContent) : {
        paired: false,
        active_feeder_id: null,
        feeders: [],
        account: {name: 'Farmer', email: '', preferred_portion_g: 20},
        routes: {}
    };

    const routes = {
        feeders: bootstrap.routes?.feeders || '/mobile/feeders',
        discover: bootstrap.routes?.discover || '/mobile/feeders/discover',
        pair: bootstrap.routes?.pair || '/mobile/feeders/pair',
        select: bootstrap.routes?.select || '/mobile/feeders/select',
        feederBase: bootstrap.routes?.feederBase || '/mobile/feeders',
        account: bootstrap.routes?.account || '/mobile/account',
        status: bootstrap.routes?.status || page.dataset.status,
        history: bootstrap.routes?.history || page.dataset.history,
        feed: bootstrap.routes?.feed || page.dataset.feed,
        schedules: bootstrap.routes?.schedules || page.dataset.schedules,
        notifications: bootstrap.routes?.notifications || page.dataset.notifications,
        notificationsReadAll: bootstrap.routes?.notificationsReadAll || '/mobile/feed-notifications/read-all'
    };

    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const feedButton = document.querySelector('#feed-button');
    const portionInput = document.querySelector('#portion-input');
    const schedulePortionInput = document.querySelector('#sched-portion');
    const toast = document.querySelector('#toast');

    let feeders = Array.isArray(bootstrap.feeders) ? bootstrap.feeders : [];
    let activeFeederId = bootstrap.active_feeder_id || (feeders[0]?.id ?? null);
    let preferredPortion = Number(localStorage.getItem('feedsense-portion'))
        || Number(bootstrap.account?.preferred_portion_g)
        || 20;
    preferredPortion = clampPortion(preferredPortion);

    let portion = preferredPortion;
    let sending = false;
    let historyCursor = null;
    let historyBusy = false;
    const seenNotifications = new Set();
    let connectionMode = localStorage.getItem('feedsense-mode') || 'cloud';
    let bleReportedSleeping = false;

    const SERVICE_UUID = '8d2f5a10-4c71-4f59-9e31-1b2e3d4c5a60';
    const COMMAND_UUID = '8d2f5a11-4c71-4f59-9e31-1b2e3d4c5a60';
    const STATUS_UUID = '8d2f5a12-4c71-4f59-9e31-1b2e3d4c5a60';

    function clampPortion(value) {
        const num = Number(value);
        if (!Number.isFinite(num)) return 20;
        return Math.max(1, Math.min(500, Math.round(num * 10) / 10));
    }

    function getActiveFeeder() {
        return feeders.find(f => Number(f.id) === Number(activeFeederId)) || feeders[0] || null;
    }

    function getCalibrationRate() {
        const active = getActiveFeeder();
        const cached = Number(localStorage.getItem('feedsense-cal-rate'));
        return Number(active?.milliseconds_per_gram) || cached || 28.22;
    }

    function getActivePasscode() {
        const manualBle = document.querySelector('#ble-passcode-input')?.value?.trim();
        if (manualBle) return manualBle;
        const active = getActiveFeeder();
        return active?.passcode || localStorage.getItem('feedsense-ble-passcode') || '123456';
    }

    function durationForPortion(grams) {
        return Math.min(60000, Math.max(100, Math.round(grams * getCalibrationRate())));
    }

    function isFeederSleeping() {
        if (connectionMode === 'bluetooth') return bleReportedSleeping;
        return Boolean(getActiveFeeder()?.is_sleeping);
    }

    function makeBrowserBluetooth() {
        if (!navigator.bluetooth) return null;
        let feeder = null;
        let commandCharacteristic = null;
        let statusCharacteristic = null;
        const emit = status => window.dispatchEvent(new CustomEvent('feedsense-ble-status', {detail: status}));
        const disconnected = () => emit({online: false, feeding: false, sleeping: false});
        return {
            kind: 'web',
            isConnected: () => Boolean(feeder && feeder.gatt && feeder.gatt.connected),
            connect() {
                if (!window.isSecureContext) {
                    return Promise.reject(new Error('Bluetooth requires HTTPS or localhost. Open the app through a secure address.'));
                }
                return navigator.bluetooth.requestDevice({
                    filters: [
                        {services: [SERVICE_UUID]},
                        {namePrefix: 'FeedSense'}
                    ],
                    optionalServices: [SERVICE_UUID]
                })
                    .then(async selectedFeeder => {
                        feeder = selectedFeeder;
                        feeder.addEventListener('gattserverdisconnected', disconnected);
                        const server = await feeder.gatt.connect();
                        const service = await server.getPrimaryService(SERVICE_UUID);
                        commandCharacteristic = await service.getCharacteristic(COMMAND_UUID);
                        statusCharacteristic = await service.getCharacteristic(STATUS_UUID);
                        statusCharacteristic.addEventListener('characteristicvaluechanged', event => {
                            try {
                                emit(JSON.parse(new TextDecoder().decode(event.target.value)));
                            } catch {
                                emit({online: true, feeding: false});
                            }
                        });
                        await statusCharacteristic.startNotifications();
                        const value = await statusCharacteristic.readValue();
                        try {
                            emit(JSON.parse(new TextDecoder().decode(value)));
                        } catch {
                            emit({online: true, feeding: false});
                        }
                        await this.sendCommand(JSON.stringify({
                            action: 'auth',
                            passcode: getActivePasscode()
                        }));
                    });
            },
            sendCommand(jsonString) {
                if (!this.isConnected() || !commandCharacteristic) {
                    return Promise.reject(new Error('Connect to the feeder first.'));
                }
                const payload = new TextEncoder().encode(jsonString);
                return commandCharacteristic.writeValueWithResponse(payload);
            },
            feed(durationMs, passcode) {
                return this.sendCommand(JSON.stringify({
                    action: 'feed',
                    duration_ms: Math.max(100, Math.min(60000, durationMs)),
                    passcode: passcode || getActivePasscode()
                }));
            }
        };
    }

    const bluetooth = window.FeedSenseBluetooth || makeBrowserBluetooth();

    function sendBleCommandObject(payloadObj) {
        if (!bluetooth || !bluetooth.isConnected()) {
            throw new Error('Connect to the feeder in Settings first.');
        }
        const json = JSON.stringify(payloadObj);
        if (typeof bluetooth.sendCommand === 'function') {
            return bluetooth.sendCommand(json);
        }
        if (payloadObj.action === 'feed') {
            return bluetooth.feed(payloadObj.duration_ms, payloadObj.passcode);
        }
        throw new Error('Rebuild the Android APK to use this Bluetooth control command.');
    }

    function showMessage(message) {
        toast.textContent = message;
        toast.classList.add('visible');
        window.clearTimeout(showMessage.timer);
        showMessage.timer = window.setTimeout(() => {
            toast.textContent = '';
            toast.classList.remove('visible');
        }, 5500);
    }

    async function apiJson(url, method = 'GET', body = null) {
        const headers = {Accept: 'application/json'};
        if (method !== 'GET') {
            headers['Content-Type'] = 'application/json';
            headers['X-CSRF-TOKEN'] = csrf;
        }
        const response = await fetch(url, {
            method,
            headers,
            body: body !== null ? JSON.stringify(body) : undefined
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok) {
            const firstValidationError = data?.errors
                ? Object.values(data.errors).flat()[0]
                : null;
            throw new Error(firstValidationError || data?.message || 'Request could not be completed.');
        }
        return data;
    }

    function updatePortionHint() {
        const rate = getCalibrationRate();
        const durationSec = (durationForPortion(portion) / 1000).toFixed(2);
        const hint = document.querySelector('#feed-duration-hint');
        if (hint) {
            hint.textContent = `Calibrated at ${rate.toFixed(2)} ms/g · ≈ ${durationSec} s gate open`;
        }
    }

    function setPortionValue(nextValue, syncInput = true) {
        portion = clampPortion(nextValue);
        if (syncInput && portionInput) {
            portionInput.value = portion;
        }
        localStorage.setItem('feedsense-portion', String(portion));
        updatePortionHint();
    }

    function updateSleepUI() {
        const sleeping = isFeederSleeping();
        const active = getActiveFeeder();
        document.querySelector('#sleep-banner').hidden = !sleeping;
        const toggle = document.querySelector('#sleep-mode-toggle');
        if (toggle) toggle.checked = sleeping;
        const caption = document.querySelector('#sleep-state-caption');
        if (caption) {
            caption.textContent = sleeping
                ? 'Eco Sleep active (LEDs & servo power off)'
                : 'Feeder is currently awake';
        }
        if (active) {
            document.querySelector('#night-sleep-enabled').checked = Boolean(active.night_sleep_enabled);
            if (active.night_sleep_start) document.querySelector('#night-sleep-start').value = active.night_sleep_start;
            if (active.night_sleep_end) document.querySelector('#night-sleep-end').value = active.night_sleep_end;
        }
        if (!sending) {
            const unpaired = connectionMode === 'cloud' && !active;
            feedButton.disabled = sleeping || unpaired;
            feedButton.querySelector('span').textContent = sleeping
                ? 'Sleeping · Wake first'
                : (unpaired ? 'Pair feeder first' : 'Feed now');
        }
    }

    function renderFeederState() {
        const active = getActiveFeeder();
        const hasPaired = feeders.length > 0 && Boolean(active);

        document.querySelector('#unpaired-banner').hidden = hasPaired || connectionMode === 'bluetooth';
        document.querySelector('#paired-feeder-controls').hidden = !hasPaired;

        const homeSwitcherBar = document.querySelector('#home-switcher-bar');
        const homeSelect = document.querySelector('#home-feeder-select');
        const settingsSelect = document.querySelector('#settings-feeder-select');

        homeSwitcherBar.hidden = feeders.length <= 1;
        [homeSelect, settingsSelect].forEach(select => {
            if (!select) return;
            select.replaceChildren();
            feeders.forEach(item => {
                const option = document.createElement('option');
                option.value = String(item.id);
                option.textContent = `${item.nickname} (${item.device_id})`;
                option.selected = Number(item.id) === Number(active?.id);
                select.append(option);
            });
        });

        document.querySelector('#active-mode-pill').textContent = connectionMode === 'bluetooth' ? 'Bluetooth' : 'Cloud';

        if (active) {
            activeFeederId = active.id;
            page.dataset.device = active.device_id;
            document.querySelector('#pond-nickname').textContent = active.nickname || active.name;
            document.querySelector('#device-name').textContent = active.device_id;
            document.querySelector('#settings-device-id').textContent = active.device_id;
            document.querySelector('#feeder-nickname-input').value = active.nickname || active.name;
            document.querySelector('#feeder-default-portion').value = active.default_portion_g || portion;

            const blePassInput = document.querySelector('#ble-passcode-input');
            if (active.passcode) {
                if (!blePassInput.value) blePassInput.value = active.passcode;
                localStorage.setItem('feedsense-ble-passcode', active.passcode);
            }

            const rate = Number(active.milliseconds_per_gram) || 28.22;
            localStorage.setItem('feedsense-cal-rate', String(rate));
            document.querySelector('#settings-cal-rate').textContent = `${rate.toFixed(2)} ms/g`;
            document.querySelector('#metric-calibration').innerHTML = `${rate.toFixed(2)} <small>ms / g</small>`;

            const calTarget = Number(document.querySelector('#cal-target-grams')?.value) || 20;
            document.querySelector('#cal-duration-ms').value = Math.min(60000, Math.max(100, Math.round(calTarget * rate)));

            const wifiEl = document.querySelector('#feeder-current-wifi');
            if (wifiEl) {
                wifiEl.textContent = active.wifi_ssid
                    ? `${active.wifi_ssid}${active.ip ? ` (${active.ip})` : ''}`
                    : (active.online ? 'Connected' : 'Offline');
            }
        } else {
            document.querySelector('#pond-nickname').textContent = connectionMode === 'bluetooth'
                ? 'Nearby Bluetooth Feeder'
                : 'No feeder connected';
            document.querySelector('#device-name').textContent = connectionMode === 'bluetooth'
                ? (page.dataset.device || 'pond-feeder-01')
                : 'Not paired';
            document.querySelector('#settings-device-id').textContent = '—';
            const wifiEl = document.querySelector('#feeder-current-wifi');
            if (wifiEl) wifiEl.textContent = 'Not paired';
        }

        updatePortionHint();
        updateSleepUI();
    }

    function upsertFeederInList(updatedFeeder) {
        const idx = feeders.findIndex(f => Number(f.id) === Number(updatedFeeder.id));
        if (idx >= 0) feeders[idx] = updatedFeeder;
        else feeders.push(updatedFeeder);
        activeFeederId = updatedFeeder.id;
        renderFeederState();
    }

    async function refreshFeeders() {
        try {
            const payload = await apiJson(routes.feeders);
            feeders = payload.feeders || [];
            activeFeederId = payload.active_feeder_id || (feeders[0]?.id ?? null);
            renderFeederState();
        } catch {
            renderFeederState();
        }
    }

    function setDarkMode(enabled) {
        document.body.classList.toggle('dark-mode', enabled);
        document.querySelector('#dark-mode-toggle').checked = enabled;
        localStorage.setItem('feedsense-dark-mode', enabled ? 'on' : 'off');
        document.querySelector('meta[name="theme-color"]').content = enabled ? '#0F1E30' : '#F1F6FC';
    }

    function updateModeUI() {
        document.querySelectorAll('[data-mode]').forEach(button => {
            button.classList.toggle('selected', button.dataset.mode === connectionMode);
        });
        const connected = connectionMode === 'bluetooth' && bluetooth && bluetooth.isConnected();
        document.querySelector('#mode-status-text').textContent = connectionMode === 'cloud'
            ? 'Cloud mode selected' : (connected ? 'Bluetooth connected' : 'Bluetooth not connected');
        document.querySelector('#mode-status-dot').classList.toggle('online', connectionMode === 'cloud' || connected);
        document.querySelector('#ble-connect').hidden = connectionMode !== 'bluetooth';
        document.querySelector('#ble-passcode-box').hidden = connectionMode !== 'bluetooth';
        document.querySelector('#ble-help').textContent = connectionMode === 'bluetooth'
            ? (bluetooth?.kind === 'web'
                ? (!window.isSecureContext
                    ? 'Web Bluetooth requires HTTPS or localhost. Open this app in Android Chrome at a secure address.'
                    : 'Web Bluetooth is ready. Keep the ESP32 nearby and ensure the passcode matches.')
                : (bluetooth ? 'Bluetooth mode controls this feeder nearby with passcode verification.'
                    : (!window.isSecureContext
                        ? 'Android Chrome needs HTTPS or localhost for Bluetooth access.'
                        : 'This browser does not expose Web Bluetooth. Use Android Chrome or the FeedSense APK.')))
            : 'Cloud mode sends authenticated commands through FeedSense and EMQX.';
        document.querySelectorAll('#schedule-form input, #schedule-form button, #schedule-list button')
            .forEach(control => { control.disabled = false; });
        document.querySelector('#enable-reminders').disabled = connectionMode !== 'cloud';
        if (connectionMode === 'bluetooth') {
            loadSchedules();
        }

        renderFeederState();

        if (connectionMode === 'bluetooth') {
            const online = Boolean(connected);
            const badge = document.querySelector('#connection');
            badge.className = 'connection ' + (online ? (bleReportedSleeping ? 'sleeping' : 'connected') : 'error');
            badge.querySelector('span').textContent = online
                ? (bleReportedSleeping ? 'Sleeping (BLE)' : 'Bluetooth connected')
                : 'Bluetooth nearby';
            document.querySelector('#metric-status').textContent = online
                ? (bleReportedSleeping ? 'Eco Sleep' : 'Connected by Bluetooth')
                : 'Connect feeder in Settings';
            document.querySelector('#status-dot').className = online ? (bleReportedSleeping ? 'sleeping' : 'online') : '';
        } else {
            loadStatus();
        }
    }

    function showScreen(name) {
        document.querySelectorAll('[data-screen]').forEach(screen => {
            screen.classList.toggle('active', screen.dataset.screen === name);
        });
        document.querySelectorAll('[data-view]').forEach(tab => {
            const selected = tab.dataset.view === name;
            tab.classList.toggle('active', selected);
            if (selected) tab.setAttribute('aria-current', 'page');
            else tab.removeAttribute('aria-current');
        });
        window.scrollTo({top: 0, behavior: 'smooth'});
        if (name === 'activity') {
            if (connectionMode === 'cloud') loadHistory(true);
            else showMessage('Activity history is available in Cloud mode.');
        }
        if (name === 'schedule') {
            loadSchedules();
            if (connectionMode === 'cloud') {
                loadNotifications(true);
            }
        }
    }

    document.querySelectorAll('[data-view]').forEach(tab => {
        tab.addEventListener('click', () => showScreen(tab.dataset.view));
    });

    document.querySelectorAll('[data-mode]').forEach(button => button.addEventListener('click', () => {
        connectionMode = button.dataset.mode;
        localStorage.setItem('feedsense-mode', connectionMode);
        updateModeUI();
        showMessage(connectionMode === 'cloud' ? 'Cloud mode selected.' : 'Bluetooth mode selected. Connect to your feeder nearby.');
    }));

    document.querySelector('#dark-mode-toggle').addEventListener('change', event => setDarkMode(event.target.checked));

    document.querySelector('#ble-connect').addEventListener('click', () => {
        if (!bluetooth) {
            showMessage('Bluetooth control needs Android Chrome or the FeedSense APK.');
            return;
        }
        const pass = getActivePasscode();
        if (typeof bluetooth.setPasscode === 'function') {
            bluetooth.setPasscode(pass);
        }
        const attempt = bluetooth.connect();
        if (attempt && typeof attempt.catch === 'function') {
            attempt.catch(error => showMessage(error.message || 'Could not connect to the feeder over Bluetooth.'));
        }
        showMessage('Searching for FeedSense feeder nearby…');
    });

    document.querySelector('#ble-passcode-input')?.addEventListener('change', event => {
        const val = event.target.value.trim();
        if (val) {
            localStorage.setItem('feedsense-ble-passcode', val);
            if (bluetooth && typeof bluetooth.setPasscode === 'function') {
                bluetooth.setPasscode(val);
            }
        }
    });

    window.addEventListener('feedsense-ble-status', event => {
        const status = event.detail || {};
        const online = Boolean(status.online);
        bleReportedSleeping = Boolean(status.sleeping);

        if (status.feeder) {
            page.dataset.device = status.feeder;
            document.querySelector('#device-name').textContent = status.feeder;
            const homePairInput = document.querySelector('#home-pair-device');
            if (homePairInput && !homePairInput.value.trim()) homePairInput.value = status.feeder;
            const settingsPairInput = document.querySelector('#pair-device-id');
            if (settingsPairInput && !settingsPairInput.value.trim()) settingsPairInput.value = status.feeder;
        }

        if (status.wifi_ssid) {
            const wifiEl = document.querySelector('#feeder-current-wifi');
            if (wifiEl) {
                wifiEl.textContent = `${status.wifi_ssid}${status.ip ? ` (${status.ip})` : ''}`;
            }
        }

        if (status.error) {
            showMessage(status.error);
        } else if (status.event === 'auth_ok') {
            showMessage(`Authenticated with ${status.feeder || 'feeder'} over Bluetooth.`);
            syncTimeAndSchedulesOverBle();
        } else if (status.event === 'wifi_scan') {
            populateWifiNetworks(status.networks || []);
            showMessage('Nearby Wi-Fi networks loaded.');
        } else if (status.event === 'wifi_saved') {
            showMessage(`Wi-Fi saved (${status.ssid || ''}). Feeder is connecting...`);
        } else if (status.event === 'time_synced') {
            // Clock synced from phone
        } else if (status.event === 'schedules_synced') {
            showMessage('Feeding schedules saved onto feeder.');
        } else if (status.event === 'passcode_updated') {
            showMessage('Feeder hardware passcode updated over Bluetooth.');
        } else if (status.event === 'identify_ok') {
            showMessage('Blinking feeder LEDs now.');
        }

        const badge = document.querySelector('#connection');
        badge.className = 'connection ' + (online ? (bleReportedSleeping ? 'sleeping' : 'connected') : 'error');
        badge.querySelector('span').textContent = online
            ? (bleReportedSleeping ? 'Sleeping (BLE)' : 'Bluetooth connected')
            : 'Bluetooth disconnected';
        document.querySelector('#metric-status').textContent = online
            ? (bleReportedSleeping ? 'Eco Sleep' : (status.feeding ? 'Feeding' : 'Online'))
            : 'Connect feeder in Settings';
        document.querySelector('#status-dot').className = online ? (bleReportedSleeping ? 'sleeping' : 'online') : '';
        document.querySelector('#mode-status-text').textContent = online ? 'Bluetooth connected' : 'Bluetooth not connected';
        document.querySelector('#mode-status-dot').classList.toggle('online', online);
        updateSleepUI();
    });

    // Editable portion input & synced - / + step buttons
    setPortionValue(portion, true);
    if (schedulePortionInput) schedulePortionInput.value = portion;

    portionInput.addEventListener('input', () => {
        const raw = portionInput.value.trim();
        if (raw === '') return;
        const parsed = Number(raw);
        if (Number.isFinite(parsed) && parsed >= 1 && parsed <= 500) {
            setPortionValue(parsed, false);
        }
    });

    portionInput.addEventListener('blur', () => {
        setPortionValue(portionInput.value === '' ? preferredPortion : portionInput.value, true);
    });

    document.querySelectorAll('[data-step]').forEach(control => {
        control.addEventListener('click', () => {
            const delta = Number(control.dataset.step);
            const next = portion === 1 && delta > 0 ? delta : portion + delta;
            setPortionValue(next, true);
        });
    });

    // Pairing & Switching Feeders
    async function handlePairForm(event) {
        event.preventDefault();
        const form = event.currentTarget;
        const values = new FormData(form);
        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;
        try {
            const result = await apiJson(routes.pair, 'POST', {
                device_id: String(values.get('device_id') || '').trim(),
                passcode: String(values.get('passcode') || ''),
                nickname: String(values.get('nickname') || '').trim() || null
            });
            upsertFeederInList(result.feeder);
            form.reset();
            showMessage(`${result.feeder.nickname} (${result.feeder.device_id}) connected!`);
            await Promise.all([loadStatus(), loadSchedules(), loadHistory(true)]);
        } catch (error) {
            showMessage(error.message);
        } finally {
            button.disabled = false;
        }
    }

    document.querySelector('#home-pair-form')?.addEventListener('submit', handlePairForm);
    document.querySelector('#settings-pair-form')?.addEventListener('submit', handlePairForm);

    async function switchActiveFeeder(feederId) {
        try {
            const result = await apiJson(routes.select, 'POST', {feeder_id: Number(feederId)});
            upsertFeederInList(result.feeder);
            showMessage(`Active feeder: ${result.feeder.nickname} (${result.feeder.device_id})`);
            await Promise.all([loadStatus(), loadSchedules(), loadHistory(true)]);
        } catch (error) {
            showMessage(error.message);
        }
    }

    document.querySelector('#home-feeder-select')?.addEventListener('change', e => switchActiveFeeder(e.target.value));
    document.querySelector('#settings-feeder-select')?.addEventListener('change', e => switchActiveFeeder(e.target.value));

    document.querySelector('#feeder-prefs-form')?.addEventListener('submit', async event => {
        event.preventDefault();
        const active = getActiveFeeder();
        if (!active) return;
        const form = event.currentTarget;
        const values = new FormData(form);
        const defPortion = clampPortion(values.get('default_portion_g'));
        try {
            const result = await apiJson(`${routes.feederBase}/${active.id}`, 'PATCH', {
                nickname: String(values.get('nickname') || '').trim(),
                default_portion_g: defPortion
            });
            preferredPortion = defPortion;
            setPortionValue(defPortion, true);
            if (schedulePortionInput) schedulePortionInput.value = defPortion;
            upsertFeederInList(result.feeder);
            showMessage(result.message);
        } catch (error) {
            showMessage(error.message);
        }
    });

    document.querySelector('#unpair-feeder-btn')?.addEventListener('click', async () => {
        const active = getActiveFeeder();
        if (!active) return;
        try {
            const result = await apiJson(`${routes.feederBase}/${active.id}/unpair`, 'DELETE');
            feeders = feeders.filter(f => Number(f.id) !== Number(active.id));
            activeFeederId = result.active_feeder_id || (feeders[0]?.id ?? null);
            renderFeederState();
            showMessage(result.message);
            await Promise.all([loadStatus(), loadSchedules(), loadHistory(true)]);
        } catch (error) {
            showMessage(error.message);
        }
    });

    // Blink LED Identify
    document.querySelector('#identify-feeder-btn')?.addEventListener('click', async () => {
        if (connectionMode === 'bluetooth') {
            try {
                await sendBleCommandObject({action: 'identify', passcode: getActivePasscode()});
                showMessage('Blinking feeder LEDs via Bluetooth…');
            } catch (error) {
                showMessage(error.message);
            }
            return;
        }
        const active = getActiveFeeder();
        if (!active) return;
        try {
            const result = await apiJson(`${routes.feederBase}/${active.id}/identify`, 'POST');
            showMessage(result.message);
        } catch (error) {
            showMessage(error.message);
        }
    });

    // Sleep Mode & Night Sleep Schedule
    async function setFeederSleepState(targetSleeping, includeSchedule = false) {
        const nightEnabled = document.querySelector('#night-sleep-enabled').checked;
        const nightStart = document.querySelector('#night-sleep-start').value || '19:00';
        const nightEnd = document.querySelector('#night-sleep-end').value || '06:00';

        if (connectionMode === 'bluetooth') {
            try {
                await sendBleCommandObject({
                    action: 'set_sleep',
                    passcode: getActivePasscode(),
                    sleeping: Boolean(targetSleeping),
                    night_enabled: nightEnabled,
                    night_start: nightStart,
                    night_end: nightEnd
                });
                bleReportedSleeping = Boolean(targetSleeping);
                updateModeUI();
                showMessage(targetSleeping
                    ? 'Eco Sleep enabled over Bluetooth.'
                    : 'Feeder woken over Bluetooth.');
            } catch (error) {
                showMessage(error.message);
                updateSleepUI();
            }
            return;
        }

        const active = getActiveFeeder();
        if (!active) {
            showMessage('Connect a feeder first.');
            updateSleepUI();
            return;
        }

        try {
            const payload = {is_sleeping: Boolean(targetSleeping)};
            if (includeSchedule) {
                payload.night_sleep_enabled = nightEnabled;
                payload.night_sleep_start = nightStart;
                payload.night_sleep_end = nightEnd;
            }
            const result = await apiJson(`${routes.feederBase}/${active.id}/sleep`, 'POST', payload);
            upsertFeederInList(result.feeder);
            await loadStatus();
            showMessage(includeSchedule ? 'Night Sleep schedule saved.' : result.message);
        } catch (error) {
            showMessage(error.message);
            updateSleepUI();
        }
    }

    document.querySelector('#sleep-mode-toggle')?.addEventListener('change', event => {
        setFeederSleepState(event.target.checked, false);
    });

    document.querySelector('#home-wake-btn')?.addEventListener('click', () => {
        setFeederSleepState(false, false);
    });

    document.querySelector('#night-sleep-form')?.addEventListener('submit', event => {
        event.preventDefault();
        setFeederSleepState(isFeederSleeping(), true);
    });

    // Dispenser Calibration Wizard
    document.querySelector('#cal-target-grams')?.addEventListener('input', event => {
        const grams = clampPortion(event.target.value);
        document.querySelector('#cal-duration-ms').value = durationForPortion(grams);
    });

    document.querySelector('#cal-run-test-btn')?.addEventListener('click', async () => {
        const targetGrams = clampPortion(document.querySelector('#cal-target-grams').value || 20);
        const durationMs = durationForPortion(targetGrams);
        document.querySelector('#cal-duration-ms').value = durationMs;

        if (isFeederSleeping()) {
            showMessage('Wake the feeder from Eco Sleep before running a test dose.');
            return;
        }

        if (connectionMode === 'bluetooth') {
            try {
                await sendBleCommandObject({
                    action: 'feed',
                    duration_ms: durationMs,
                    passcode: getActivePasscode()
                });
                showMessage(`Test dose sent (${durationMs} ms). Weigh the pellets and enter actual grams.`);
                document.querySelector('#cal-actual-grams').focus();
            } catch (error) {
                showMessage(error.message);
            }
            return;
        }

        const active = getActiveFeeder();
        if (!active) {
            showMessage('Connect a feeder first.');
            return;
        }

        try {
            const result = await apiJson(`${routes.feederBase}/${active.id}/calibrate-test`, 'POST', {
                portion_g: targetGrams
            });
            document.querySelector('#cal-duration-ms').value = result.duration_ms;
            showMessage(result.message);
            document.querySelector('#cal-actual-grams').focus();
        } catch (error) {
            showMessage(error.message);
        }
    });

    document.querySelector('#calibration-save-form')?.addEventListener('submit', async event => {
        event.preventDefault();
        const durationMs = Number(document.querySelector('#cal-duration-ms').value);
        const actualGrams = Number(document.querySelector('#cal-actual-grams').value);
        if (!Number.isFinite(durationMs) || !Number.isFinite(actualGrams) || actualGrams <= 0) {
            showMessage('Enter valid gate open milliseconds and actual weighed grams.');
            return;
        }

        const active = getActiveFeeder();
        if (!active) {
            const localRate = Math.max(5, Math.min(2000, Math.round((durationMs / actualGrams) * 100) / 100));
            localStorage.setItem('feedsense-cal-rate', String(localRate));
            document.querySelector('#settings-cal-rate').textContent = `${localRate.toFixed(2)} ms/g`;
            updatePortionHint();
            showMessage(`Local Bluetooth calibration saved (${localRate.toFixed(2)} ms/g).`);
            return;
        }

        try {
            const result = await apiJson(`${routes.feederBase}/${active.id}/calibrate`, 'POST', {
                test_duration_ms: durationMs,
                actual_grams: actualGrams
            });
            upsertFeederInList(result.feeder);
            document.querySelector('#cal-actual-grams').value = '';
            showMessage(result.message);
        } catch (error) {
            showMessage(error.message);
        }
    });

    // Feeder Passcode Update
    document.querySelector('#feeder-passcode-form')?.addEventListener('submit', async event => {
        event.preventDefault();
        const form = event.currentTarget;
        const values = new FormData(form);
        const currentPasscode = String(values.get('current_passcode') || '');
        const newPasscode = String(values.get('new_passcode') || '');
        const confirmPasscode = String(values.get('new_passcode_confirmation') || '');

        if (newPasscode !== confirmPasscode) {
            showMessage('New feeder passcode confirmation does not match.');
            return;
        }

        if (connectionMode === 'bluetooth' && bluetooth && bluetooth.isConnected()) {
            try {
                await sendBleCommandObject({
                    action: 'set_passcode',
                    current_passcode: currentPasscode,
                    new_passcode: newPasscode
                });
            } catch (error) {
                showMessage(error.message);
                return;
            }
        }

        const active = getActiveFeeder();
        if (!active) {
            localStorage.setItem('feedsense-ble-passcode', newPasscode);
            document.querySelector('#ble-passcode-input').value = newPasscode;
            form.reset();
            showMessage('Bluetooth feeder passcode updated.');
            return;
        }

        try {
            const result = await apiJson(`${routes.feederBase}/${active.id}/passcode`, 'POST', {
                current_passcode: currentPasscode,
                new_passcode: newPasscode,
                new_passcode_confirmation: confirmPasscode
            });
            document.querySelector('#ble-passcode-input').value = newPasscode;
            upsertFeederInList(result.feeder);
            form.reset();
            showMessage(result.message);
        } catch (error) {
            showMessage(error.message);
        }
    });

    // Account Login Credentials Update
    document.querySelector('#account-credentials-form')?.addEventListener('submit', async event => {
        event.preventDefault();
        const form = event.currentTarget;
        const values = new FormData(form);
        const payload = {
            name: String(values.get('name') || '').trim(),
            email: String(values.get('email') || '').trim()
        };
        const newPassword = String(values.get('new_password') || '');
        if (newPassword) {
            payload.current_password = String(values.get('current_password') || '');
            payload.new_password = newPassword;
            payload.new_password_confirmation = String(values.get('new_password_confirmation') || '');
        }

        try {
            const result = await apiJson(routes.account, 'PATCH', payload);
            const displayName = (result.account?.name || 'Farmer').split('@')[0];
            document.querySelector('#account-greeting-name').textContent =
                displayName.charAt(0).toUpperCase() + displayName.slice(1);
            const avatarBtn = document.querySelector('#account-avatar-btn');
            if (avatarBtn) avatarBtn.textContent = displayName.charAt(0).toUpperCase();
            form.querySelector('#account-current-password').value = '';
            form.querySelector('#account-new-password').value = '';
            form.querySelector('#account-confirm-password').value = '';
            showMessage(result.message);
        } catch (error) {
            showMessage(error.message);
        }
    });

    async function loadStatus() {
        if (connectionMode !== 'cloud') return;
        try {
            const status = await apiJson(routes.status);
            const badge = document.querySelector('#connection');
            if (!status.paired) {
                badge.className = 'connection error';
                badge.querySelector('span').textContent = 'Pair feeder';
                document.querySelector('#metric-status').textContent = 'Enter feeder passcode';
                document.querySelector('#status-dot').className = '';
                return;
            }

            const active = getActiveFeeder();
            if (active && Number(active.id) === Number(status.feeder_id)) {
                active.is_sleeping = Boolean(status.sleeping);
                active.online = Boolean(status.online);
                if (status.milliseconds_per_gram) {
                    active.milliseconds_per_gram = Number(status.milliseconds_per_gram);
                }
            }

            const sleeping = Boolean(status.sleeping);
            badge.className = 'connection ' + (sleeping ? 'sleeping' : (status.online ? 'connected' : 'error'));
            badge.querySelector('span').textContent = sleeping
                ? 'Eco Sleep'
                : (status.online ? 'Feeder online' : 'Feeder offline');
            document.querySelector('#metric-status').textContent = sleeping
                ? 'Eco Sleep (energy saver)'
                : (status.online ? (status.feeding ? 'Feeding' : 'Online') : 'Waiting for device');
            document.querySelector('#status-dot').className = sleeping ? 'sleeping' : (status.online ? 'online' : '');

            if (status.food_percent !== null && status.food_percent !== undefined &&
                Number.isFinite(Number(status.food_percent))) {
                document.querySelector('#food-level').textContent = `${Number(status.food_percent)}% hopper`;
            }
            document.querySelector('#next-feed').textContent = status.next_feed || 'No schedule';
            updateSleepUI();
        } catch {
            const badge = document.querySelector('#connection');
            badge.className = 'connection error';
            badge.querySelector('span').textContent = 'Status unavailable';
            document.querySelector('#metric-status').textContent = 'Status unavailable';
            document.querySelector('#status-dot').className = '';
        }
    }

    function formatDate(value) {
        return new Date(value).toLocaleString([], {
            month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit'
        });
    }

    function eventLabel(event) {
        const source = event.source === 'scheduled' ? 'Scheduled' : 'Manual';
        const state = {
            queued: 'feed sent', started: 'feeding in progress',
            completed: 'feeding completed', failed: 'feeding failed'
        }[event.result] || 'feeding update';
        return source + ' ' + state;
    }

    function appendEvent(container, event) {
        const row = document.createElement('div');
        row.className = 'entry';
        const mark = document.createElement('b');
        mark.setAttribute('aria-hidden', 'true');
        mark.textContent = event.result === 'completed' ? '✓' : event.result === 'failed' ? '!' : '·';
        const detail = document.createElement('span');
        detail.append(document.createTextNode(eventLabel(event)));
        const time = document.createElement('small');
        time.textContent = `${event.device_id ? event.device_id + ' · ' : ''}${formatDate(event.created_at)}`;
        detail.append(time);
        const grams = document.createElement('strong');
        grams.textContent = Number(event.portion_g) + ' g';
        row.append(mark, detail, grams);
        container.append(row);
    }

    async function loadHistory(reset = true) {
        if (connectionMode !== 'cloud') return;
        if (historyBusy) return;
        historyBusy = true;
        const list = document.querySelector('#history-list');
        const more = document.querySelector('#load-more');
        if (reset) {
            historyCursor = null;
            list.replaceChildren(Object.assign(document.createElement('p'), {
                className: 'loading', textContent: 'Loading activity'
            }));
        }

        const params = new URLSearchParams();
        const source = document.querySelector('#filter-source').value;
        const result = document.querySelector('#filter-result').value;
        const from = document.querySelector('#filter-from').value;
        const to = document.querySelector('#filter-to').value;
        if (source) params.set('source', source);
        if (result) params.set('result', result);
        if (from) params.set('from', from);
        if (to) params.set('to', to);
        if (!reset && historyCursor) params.set('cursor', historyCursor);

        try {
            const resultPage = await apiJson(routes.history + '?' + params.toString());
            if (reset) list.replaceChildren();
            (resultPage.data || []).forEach(event => appendEvent(list, event));
            if (reset && !(resultPage.data || []).length) {
                const empty = document.createElement('p');
                empty.className = 'empty';
                empty.textContent = getActiveFeeder()
                    ? 'No activity matches these filters.'
                    : 'Connect your feeder to track feeding activity.';
                list.append(empty);
            }
            historyCursor = resultPage.next_cursor;
            more.hidden = !resultPage.has_more;
        } catch {
            if (reset) list.innerHTML = '<p class="empty">Could not load feeding activity.</p>';
            more.hidden = true;
        } finally {
            historyBusy = false;
        }
    }

    document.querySelector('#apply-filters').addEventListener('click', () => loadHistory(true));
    document.querySelector('#load-more').addEventListener('click', () => loadHistory(false));

    function formatTime(value) {
        const [hour, minute] = value.slice(0, 5).split(':').map(Number);
        const date = new Date();
        date.setHours(hour, minute, 0, 0);
        return date.toLocaleTimeString([], {hour: 'numeric', minute: '2-digit'});
    }

    function getBleSchedules() {
        try {
            const raw = localStorage.getItem('feedsense-ble-schedules');
            const parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed : [];
        } catch {
            return [];
        }
    }

    function saveBleSchedules(list) {
        localStorage.setItem('feedsense-ble-schedules', JSON.stringify(list));
    }

    function computeNextBleFeeding(schedules) {
        const active = schedules.filter(s => s.is_active);
        if (!active.length) return null;
        const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const now = new Date();
        let best = null;
        active.forEach(s => {
            const [hh, mm] = String(s.scheduled_time || '00:00').slice(0, 5).split(':').map(Number);
            const days = Array.isArray(s.days_of_week) ? s.days_of_week : [];
            for (let offset = 0; offset <= 7; offset++) {
                const candidate = new Date(now);
                candidate.setDate(now.getDate() + offset);
                candidate.setHours(hh, mm, 0, 0);
                if (candidate <= now) continue;
                if (days.length && !days.includes(dayNames[candidate.getDay()])) continue;
                if (!best || candidate < best) best = candidate;
            }
        });
        if (!best) return null;
        const today = new Date(now);
        const tomorrow = new Date(now);
        tomorrow.setDate(now.getDate() + 1);
        const dayLabel = best.toDateString() === today.toDateString()
            ? 'Today'
            : (best.toDateString() === tomorrow.toDateString()
                ? 'Tomorrow'
                : best.toLocaleDateString([], {weekday: 'short'}));
        return `${dayLabel} · ${best.toLocaleTimeString([], {hour: 'numeric', minute: '2-digit'})}`;
    }

    async function syncTimeAndSchedulesOverBle() {
        if (!bluetooth || !bluetooth.isConnected()) return;
        const passcode = getActivePasscode();
        try {
            await sendBleCommandObject({
                action: 'sync_time',
                passcode,
                epoch: Math.floor(Date.now() / 1000),
                tz_offset_sec: -new Date().getTimezoneOffset() * 60
            });
            const localSchedules = getBleSchedules();
            if (localSchedules.length) {
                await sendBleCommandObject({
                    action: 'sync_schedules',
                    passcode,
                    schedules: localSchedules.slice(0, 10).map(s => ({
                        a: Boolean(s.is_active),
                        t: String(s.scheduled_time || '06:00').slice(0, 5),
                        days: s.days_of_week || [],
                        d: durationForPortion(Number(s.portion_g) || 20)
                    }))
                });
            }
        } catch {
            // Non-fatal if BLE disconnected mid-sync
        }
    }

    async function loadSchedules() {
        const list = document.querySelector('#schedule-list');
        try {
            let schedules;
            if (connectionMode === 'bluetooth') {
                schedules = getBleSchedules();
                const nextBle = computeNextBleFeeding(schedules);
                document.querySelector('#next-feed').textContent = nextBle || 'No schedule';
            } else {
                schedules = await apiJson(routes.schedules);
                saveBleSchedules(schedules);
            }

            document.querySelector('#planned-count').textContent = schedules.length + ' planned';
            list.replaceChildren();
            if (!schedules.length) {
                const empty = document.createElement('p');
                empty.className = 'empty';
                empty.textContent = (connectionMode === 'bluetooth' || getActiveFeeder())
                    ? 'No feeding times yet. Add one above.'
                    : 'Connect your feeder first to schedule feedings.';
                list.append(empty);
                return;
            }
            schedules.forEach(schedule => {
                const row = document.createElement('div');
                row.className = 'schedule-item';
                const icon = document.createElement('span');
                icon.className = 'schedule-icon';
                icon.textContent = '◷';
                const text = document.createElement('div');
                const name = document.createElement('strong');
                name.textContent = schedule.name;
                const detail = document.createElement('small');
                detail.textContent = Number(schedule.portion_g) + ' g · ' +
                    ((schedule.days_of_week || []).length ? schedule.days_of_week.join(', ') : 'Every day');
                text.append(name, detail);
                const time = document.createElement('time');
                time.textContent = formatTime(schedule.scheduled_time);
                const toggle = document.createElement('button');
                toggle.type = 'button';
                toggle.className = 'schedule-toggle';
                toggle.textContent = schedule.is_active ? 'On' : 'Off';
                toggle.setAttribute('aria-label', schedule.is_active ? 'Pause schedule' : 'Enable schedule');
                toggle.addEventListener('click', () => changeSchedule(schedule.id, 'PATCH', {
                    is_active: !schedule.is_active
                }));
                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'schedule-delete';
                remove.textContent = 'Remove';
                remove.addEventListener('click', () => changeSchedule(schedule.id, 'DELETE'));
                row.append(icon, text, time, toggle, remove);
                if (!schedule.is_active) row.classList.add('inactive');
                list.append(row);
            });
        } catch {
            list.innerHTML = '<p class="empty">Could not load schedules.</p>';
        }
    }

    async function changeSchedule(id, method, body = null) {
        if (connectionMode === 'bluetooth') {
            let schedules = getBleSchedules();
            if (method === 'PATCH') {
                schedules = schedules.map(s => Number(s.id) === Number(id) ? {...s, ...body} : s);
            } else if (method === 'DELETE') {
                schedules = schedules.filter(s => Number(s.id) !== Number(id));
            }
            saveBleSchedules(schedules);
            await loadSchedules();
            if (bluetooth && bluetooth.isConnected()) {
                await syncTimeAndSchedulesOverBle();
            } else {
                showMessage('Updated locally. Connect Bluetooth to sync to feeder.');
            }
            return;
        }
        try {
            await apiJson(routes.schedules + '/' + id, method, body);
            await loadSchedules();
            loadStatus();
        } catch (error) {
            showMessage(error.message);
        }
    }

    document.querySelector('#schedule-form').addEventListener('submit', async event => {
        event.preventDefault();
        const form = event.currentTarget;
        const values = new FormData(form);
        const days = values.getAll('days_of_week[]');
        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;
        try {
            const payload = {
                name: String(values.get('name') || '').trim(),
                scheduled_time: String(values.get('scheduled_time') || ''),
                portion_g: clampPortion(values.get('portion_g')),
                days_of_week: days
            };

            if (connectionMode === 'bluetooth') {
                const schedules = getBleSchedules();
                if (schedules.length >= 10) {
                    throw new Error('Maximum 10 Bluetooth schedules supported on device.');
                }
                schedules.push({
                    id: Date.now(),
                    ...payload,
                    is_active: true
                });
                saveBleSchedules(schedules);
                form.reset();
                form.elements.portion_g.value = portion;
                await loadSchedules();
                if (bluetooth && bluetooth.isConnected()) {
                    await syncTimeAndSchedulesOverBle();
                } else {
                    showMessage('Schedule saved locally. Connect Bluetooth to sync to feeder.');
                }
            } else {
                await apiJson(routes.schedules, 'POST', payload);
                form.reset();
                form.elements.portion_g.value = portion;
                showMessage('Feeding time saved.');
                await loadSchedules();
                await loadStatus();
            }
        } catch (error) {
            showMessage(error.message);
        } finally {
            button.disabled = false;
        }
    });

    async function loadNotifications(quiet = false) {
        try {
            const notifications = await apiJson(routes.notifications);
            const list = document.querySelector('#notification-list');
            const bellList = document.querySelector('#bell-list');
            const bellBadge = document.querySelector('#bell-badge');
            if (list) list.replaceChildren();
            if (bellList) bellList.replaceChildren();

            let unreadCount = 0;
            notifications.forEach(item => {
                if (!item.read_at) unreadCount++;
                const data = item.data || {};
                const isSuccess = data.result === 'completed';

                if (list) {
                    const row = document.createElement('div');
                    row.className = 'feed-notice';
                    const title = document.createElement('strong');
                    title.textContent = data.title || 'Feeding update';
                    const message = document.createElement('small');
                    message.textContent = (data.message || '') + ' · ' + formatDate(item.created_at);
                    row.append(title, message);
                    list.append(row);
                }

                if (bellList) {
                    const bellRow = document.createElement('div');
                    bellRow.className = 'bell-item ' + (isSuccess ? 'success' : 'failed');
                    const title = document.createElement('strong');
                    title.textContent = data.title || 'Feeding update';
                    const message = document.createElement('small');
                    message.textContent = (data.message || '') + ' · ' + formatDate(item.created_at);
                    bellRow.append(title, message);
                    bellList.append(bellRow);
                }

                if (!seenNotifications.has(item.id)) {
                    seenNotifications.add(item.id);
                    if (!quiet) {
                        showMessage(data.message || data.title || 'Scheduled feeding updated.');
                        if ('Notification' in window && Notification.permission === 'granted') {
                            new Notification(data.title || 'FeedSense feeding update', {
                                body: data.message || '',
                                icon: '/images/feedsense-logo-white.png'
                            });
                        }
                    }
                }
            });

            if (bellList && notifications.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'empty-copy';
                empty.textContent = 'No notifications yet.';
                bellList.append(empty);
            }
            if (bellBadge) {
                bellBadge.hidden = unreadCount === 0;
                bellBadge.textContent = unreadCount > 9 ? '9+' : String(unreadCount);
            }
        } catch {
            // Activity log remains available offline.
        }
    }

    const bellBtn = document.querySelector('#bell-btn');
    const bellDrawer = document.querySelector('#bell-drawer');
    const bellCloseBtn = document.querySelector('#bell-close-btn');
    if (bellBtn && bellDrawer) {
        bellBtn.addEventListener('click', async () => {
            const opening = bellDrawer.hidden;
            bellDrawer.hidden = !opening;
            bellBtn.setAttribute('aria-expanded', String(opening));
            if (opening) {
                const badge = document.querySelector('#bell-badge');
                if (badge) {
                    badge.hidden = true;
                    badge.textContent = '0';
                }
                try {
                    await apiJson(routes.notificationsReadAll, 'POST', {});
                } catch {
                    // Ignore offline errors
                }
            }
        });
    }
    if (bellCloseBtn && bellDrawer && bellBtn) {
        bellCloseBtn.addEventListener('click', () => {
            bellDrawer.hidden = true;
            bellBtn.setAttribute('aria-expanded', 'false');
        });
    }

    function populateWifiNetworks(networks) {
        const select = document.querySelector('#wifi-ssid-select');
        if (!select) return;
        select.replaceChildren();
        const list = Array.isArray(networks) ? networks : [];
        if (!list.length) {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = 'No Wi-Fi networks found (enter manually below)';
            select.append(opt);
            return;
        }
        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = `Select Wi-Fi (${list.length} found)...`;
        select.append(placeholder);
        list.forEach(net => {
            if (!net?.ssid) return;
            const opt = document.createElement('option');
            opt.value = net.ssid;
            const lock = net.secure ? '🔒' : '🔓';
            opt.textContent = `${net.ssid} (${net.rssi} dBm) ${lock}`;
            select.append(opt);
        });
    }

    function wireDiscoverButton(btnId, listId) {
        const discoverBtn = document.querySelector(btnId);
        const discoveredList = document.querySelector(listId);
        if (!discoverBtn || !discoveredList) return;
        discoverBtn.addEventListener('click', async () => {
            discoverBtn.disabled = true;
            try {
                const res = await apiJson(routes.discover);
                const found = res.feeders || [];
                discoveredList.replaceChildren();
                if (!found.length) {
                    const p = document.createElement('small');
                    p.textContent = 'No unpaired online ESP32 feeders found right now. Power on the new ESP32 on Wi-Fi or connect via Bluetooth.';
                    discoveredList.append(p);
                    return;
                }
                found.forEach(item => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'chip-button';
                    btn.style.textAlign = 'left';
                    btn.textContent = `Use ${item.device_id}${item.mac ? ` (MAC ${item.mac})` : ''}${item.wifi_ssid ? ` · ${item.wifi_ssid}` : ''}`;
                    btn.addEventListener('click', () => {
                        const pairInput = document.querySelector('#pair-device-id');
                        const homeInput = document.querySelector('#home-pair-device');
                        const passInput = document.querySelector('#pair-passcode');
                        const homePassInput = document.querySelector('#home-pair-passcode');
                        if (pairInput) pairInput.value = item.device_id;
                        if (homeInput) homeInput.value = item.device_id;
                        if (passInput && !passInput.value) passInput.value = '123456';
                        if (homePassInput && !homePassInput.value) homePassInput.value = '123456';
                        showMessage(`Filled Feeder ID ${item.device_id}. Enter Pond Name and click Connect.`);
                    });
                    discoveredList.append(btn);
                });
            } catch (error) {
                showMessage(error.message || 'Could not search for online feeders.');
            } finally {
                discoverBtn.disabled = false;
            }
        });
    }

    wireDiscoverButton('#discover-feeders-btn', '#discovered-feeders-list');
    wireDiscoverButton('#home-discover-btn', '#home-discovered-list');

    document.querySelectorAll('[data-settings-group]').forEach(pill => {
        pill.addEventListener('click', () => {
            const group = pill.dataset.settingsGroup;
            document.querySelectorAll('[data-settings-group]').forEach(p => p.classList.toggle('active', p.dataset.settingsGroup === group));
            document.querySelectorAll('[data-settings-panel]').forEach(panel => {
                const match = panel.dataset.settingsPanel === group;
                panel.hidden = !match;
                panel.classList.toggle('active', match);
            });
        });
    });

    const wifiScanBtn = document.querySelector('#wifi-scan-btn');
    const wifiSsidSelect = document.querySelector('#wifi-ssid-select');
    const wifiSsidInput = document.querySelector('#wifi-ssid-input');
    const wifiSetupForm = document.querySelector('#wifi-setup-form');

    if (wifiSsidSelect && wifiSsidInput) {
        wifiSsidSelect.addEventListener('change', () => {
            if (wifiSsidSelect.value) wifiSsidInput.value = wifiSsidSelect.value;
        });
    }
    if (wifiScanBtn) {
        wifiScanBtn.addEventListener('click', async () => {
            if (connectionMode === 'bluetooth' && bluetooth && bluetooth.isConnected()) {
                try {
                    await sendBleCommandObject({action: 'scan_wifi', passcode: getActivePasscode()});
                    showMessage('Scanning nearby Wi-Fi networks via Bluetooth...');
                } catch (error) {
                    showMessage(error.message || 'Connect via Bluetooth first.');
                }
                return;
            }

            const active = getActiveFeeder();
            if (!active) {
                showMessage('Pair a feeder or connect via Bluetooth first.');
                return;
            }

            wifiScanBtn.disabled = true;
            try {
                showMessage('Asking feeder to scan nearby Wi-Fi networks...');
                let res = await apiJson(`${routes.feederBase}/${active.id}/wifi/scan`, 'POST', {});
                if (res.pending) {
                    await new Promise(resolve => setTimeout(resolve, 1800));
                    res = await apiJson(`${routes.feederBase}/${active.id}/wifi/networks`);
                }
                populateWifiNetworks(res.networks || []);
                showMessage((res.networks || []).length
                    ? `Found ${res.networks.length} Wi-Fi networks near feeder.`
                    : 'No Wi-Fi scan results received yet. Make sure feeder is online.');
            } catch (error) {
                showMessage(error.message || 'Could not scan Wi-Fi.');
            } finally {
                wifiScanBtn.disabled = false;
            }
        });
    }
    if (wifiSetupForm) {
        wifiSetupForm.addEventListener('submit', async event => {
            event.preventDefault();
            const ssid = (wifiSsidInput?.value || wifiSsidSelect?.value || '').trim();
            const password = document.querySelector('#wifi-password-input')?.value || '';
            if (!ssid) {
                showMessage('Select or enter a Wi-Fi network name.');
                return;
            }

            if (connectionMode === 'bluetooth' && bluetooth && bluetooth.isConnected()) {
                try {
                    await sendBleCommandObject({
                        action: 'set_wifi',
                        ssid,
                        password,
                        passcode: getActivePasscode()
                    });
                    showMessage(`Sending Wi-Fi "${ssid}" to feeder over Bluetooth...`);
                } catch (error) {
                    showMessage(error.message || 'Connect via Bluetooth first.');
                }
                return;
            }

            const active = getActiveFeeder();
            if (!active) {
                showMessage('Pair a feeder or connect via Bluetooth first.');
                return;
            }

            const saveBtn = document.querySelector('#wifi-save-btn');
            if (saveBtn) saveBtn.disabled = true;
            try {
                const res = await apiJson(`${routes.feederBase}/${active.id}/wifi`, 'POST', {ssid, password});
                showMessage(res.message || `Sent Wi-Fi "${ssid}" to feeder.`);
            } catch (error) {
                showMessage(error.message || 'Could not update feeder Wi-Fi.');
            } finally {
                if (saveBtn) saveBtn.disabled = false;
            }
        });
    }

    document.querySelector('#enable-reminders').addEventListener('click', async () => {
        if (connectionMode !== 'cloud') {
            showMessage('Scheduled reminders are available in Cloud mode.');
            return;
        }
        if (!('Notification' in window)) {
            showMessage('This browser does not support system notifications. Results stay in Activity.');
            return;
        }
        if (!window.isSecureContext) {
            showMessage('System notifications require HTTPS. Scheduled results stay in Activity.');
            return;
        }
        const permission = await Notification.requestPermission();
        showMessage(permission === 'granted'
            ? 'Feed reminders enabled while this app is open.'
            : 'Notifications are blocked. Scheduled results remain in Activity.');
    });

    feedButton.addEventListener('click', async () => {
        if (sending) return;
        setPortionValue(portionInput.value || portion, true);

        if (isFeederSleeping()) {
            showMessage('Feeder is in Eco Sleep mode. Tap "Wake now" first.');
            return;
        }

        if (connectionMode === 'bluetooth') {
            if (!bluetooth || !bluetooth.isConnected()) {
                showMessage('Connect to the feeder in Settings first.');
                return;
            }
            const durationMs = durationForPortion(portion);
            try {
                const result = sendBleCommandObject({
                    action: 'feed',
                    duration_ms: durationMs,
                    passcode: getActivePasscode()
                });
                if (result && typeof result.catch === 'function') {
                    await result;
                }
                showMessage(`Bluetooth feed command sent · ${portion} g (${durationMs} ms)`);
            } catch (error) {
                showMessage(error.message || 'Could not send the Bluetooth feed command.');
            }
            return;
        }

        if (!getActiveFeeder()) {
            showMessage('Enter your Feeder ID and Passcode above to connect first.');
            return;
        }

        sending = true;
        feedButton.disabled = true;
        feedButton.querySelector('span').textContent = 'Sending…';
        try {
            await apiJson(routes.feed, 'POST', {portion_g: portion});
            preferredPortion = portion;
            if (schedulePortionInput) schedulePortionInput.value = portion;
            showMessage(`Feed command sent · ${portion} g`);
            await loadHistory(true);
        } catch (error) {
            showMessage(error.message);
        } finally {
            sending = false;
            updateSleepUI();
        }
    });

    setDarkMode(localStorage.getItem('feedsense-dark-mode') === 'on');
    renderFeederState();
    updateModeUI();
    if (connectionMode === 'cloud') {
        refreshFeeders();
        loadHistory(true);
        loadSchedules();
        loadNotifications(true);
    } else {
        loadSchedules();
    }
    window.setInterval(() => { if (connectionMode === 'cloud') loadStatus(); }, 5000);
    window.setInterval(() => { if (connectionMode === 'cloud') loadNotifications(false); }, 8000);
    if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js', {scope: '/'}).catch(() => {});
})();
