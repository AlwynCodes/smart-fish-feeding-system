(() => {
    const page = document.body;
    const greeting = document.querySelector('#time-greeting');
    if (greeting) {
        const hour = new Date().getHours();
        greeting.textContent = hour < 12 ? 'Good morning,' : hour < 17 ? 'Good afternoon,' : 'Good evening,';
    }
    const device = page.dataset.device || 'pond-feeder-01';
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const feedButton = document.querySelector('#feed-button');
    const toast = document.querySelector('#toast');
    let portion = 25;
    let sending = false;
    let historyCursor = null;
    let historyBusy = false;
    const seenNotifications = new Set();
    let connectionMode = localStorage.getItem('feedsense-mode') || 'cloud';
    const SERVICE_UUID = '8d2f5a10-4c71-4f59-9e31-1b2e3d4c5a60';
    const COMMAND_UUID = '8d2f5a11-4c71-4f59-9e31-1b2e3d4c5a60';
    const STATUS_UUID = '8d2f5a12-4c71-4f59-9e31-1b2e3d4c5a60';

    function makeBrowserBluetooth() {
        if (!navigator.bluetooth) return null;
        let feeder = null;
        let commandCharacteristic = null;
        let statusCharacteristic = null;
        const emit = status => window.dispatchEvent(new CustomEvent('feedsense-ble-status', {detail: status}));
        const disconnected = () => emit({online: false, feeding: false});
        return {
            kind: 'web',
            isConnected: () => Boolean(feeder && feeder.gatt && feeder.gatt.connected),
            connect() {
                if (!window.isSecureContext) {
                    return Promise.reject(new Error('Bluetooth requires HTTPS or localhost. Open the app through a secure address.'));
                }
                // requestDevice must be called directly from the Connect button gesture.
                return navigator.bluetooth.requestDevice({filters: [{services: [SERVICE_UUID]}]})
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
                    });
            },
            feed(durationMs) {
                if (!this.isConnected() || !commandCharacteristic) {
                    return Promise.reject(new Error('Connect to the feeder first.'));
                }
                const payload = new TextEncoder().encode(JSON.stringify({
                    action: 'feed', duration_ms: Math.max(100, Math.min(60000, durationMs))
                }));
                return commandCharacteristic.writeValueWithResponse(payload);
            }
        };
    }

    const bluetooth = window.FeedSenseBluetooth || makeBrowserBluetooth();

    function setDarkMode(enabled) {
        document.body.classList.toggle('dark-mode', enabled);
        document.querySelector('#dark-mode-toggle').checked = enabled;
        localStorage.setItem('feedsense-dark-mode', enabled ? 'on' : 'off');
        document.querySelector('meta[name="theme-color"]').content = enabled ? '#111b1d' : '#f5faf7';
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
        document.querySelector('#ble-help').textContent = connectionMode === 'bluetooth'
            ? (bluetooth?.kind === 'web'
                ? (!window.isSecureContext
                    ? 'Web Bluetooth requires HTTPS or localhost. Open this app in Android Chrome at a secure address.'
                    : 'Web Bluetooth is ready in a supported Android browser. Keep the ESP32 nearby and Bluetooth turned on.')
                : (bluetooth ? 'Bluetooth mode controls this feeder nearby. Cloud schedules and history need Cloud mode.'
                    : (!window.isSecureContext
                        ? 'This page is not a secure origin. Android Chrome needs HTTPS or localhost for Bluetooth access.'
                        : 'This browser does not expose Web Bluetooth. Use Android Chrome or the FeedSense APK.')))
            : 'Cloud mode sends commands through FeedSense and EMQX. The server, MQTT worker, and feeder must be online.';
        document.querySelectorAll('#schedule-form input, #schedule-form button, #schedule-list button, #enable-reminders')
            .forEach(control => { control.disabled = connectionMode !== 'cloud'; });
        if (connectionMode === 'bluetooth') {
            const online = Boolean(connected);
            const badge = document.querySelector('#connection');
            badge.className = 'connection ' + (online ? 'connected' : 'error');
            badge.querySelector('span').textContent = online ? 'Bluetooth connected' : 'Bluetooth nearby';
            document.querySelector('#metric-status').textContent = online ? 'Connected by Bluetooth' : 'Connect feeder in Settings';
            document.querySelector('#status-dot').className = online ? 'online' : '';
        } else {
            loadStatus();
        }
    }

    document.querySelector('#device-name').textContent = device;

    function showMessage(message) {
        toast.textContent = message;
        toast.classList.add('visible');
        window.clearTimeout(showMessage.timer);
        showMessage.timer = window.setTimeout(() => {
            toast.textContent = '';
            toast.classList.remove('visible');
        }, 5000);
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
            if (connectionMode === 'cloud') {
                loadSchedules();
                loadNotifications(true);
            } else {
                showMessage('Schedules are managed in Cloud mode.');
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
            showMessage('Bluetooth control needs the Android APK and BLE firmware.');
            return;
        }
        const attempt = bluetooth.connect();
        if (attempt && typeof attempt.catch === 'function') {
            attempt.catch(error => showMessage(error.message || 'Could not connect to the feeder over Bluetooth.'));
        }
        showMessage('Searching for FeedSense Feeder nearby…');
    });

    window.addEventListener('feedsense-ble-status', event => {
        const status = event.detail || {};
        const online = Boolean(status.online);
        const badge = document.querySelector('#connection');
        badge.className = 'connection ' + (online ? 'connected' : 'error');
        badge.querySelector('span').textContent = online ? 'Bluetooth connected' : 'Bluetooth disconnected';
        document.querySelector('#metric-status').textContent = online
            ? (status.feeding ? 'Feeding' : 'Online') : 'Connect feeder in Settings';
        document.querySelector('#status-dot').className = online ? 'online' : '';
        document.querySelector('#mode-status-text').textContent = online ? 'Bluetooth connected' : 'Bluetooth not connected';
        document.querySelector('#mode-status-dot').classList.toggle('online', online);
    });

    document.querySelectorAll('[data-step]').forEach(control => {
        control.addEventListener('click', () => {
            portion = Math.max(1, Math.min(200, portion + Number(control.dataset.step) * 5));
            document.querySelector('#portion-value').textContent = portion;
        });
    });

    async function loadStatus() {
        try {
            const response = await fetch(page.dataset.status, {headers: {Accept: 'application/json'}});
            if (!response.ok) throw new Error('Status request failed');
            const status = await response.json();
            const badge = document.querySelector('#connection');
            badge.className = 'connection ' + (status.online ? 'connected' : 'error');
            badge.querySelector('span').textContent = status.online ? 'Feeder online' : 'Feeder offline';
            document.querySelector('#metric-status').textContent = status.online
                ? (status.feeding ? 'Feeding' : 'Online') : 'Waiting for device';
            document.querySelector('#status-dot').className = status.online ? 'online' : '';
            if (status.food_percent !== null && status.food_percent !== undefined &&
                Number.isFinite(Number(status.food_percent))) {
                document.querySelector('#food-level').innerHTML =
                    Number(status.food_percent) + '% <small>remaining</small>';
            }
            if (status.next_feed) document.querySelector('#next-feed').textContent = status.next_feed;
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
        time.textContent = formatDate(event.created_at);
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
            const response = await fetch(page.dataset.history + '?' + params.toString(), {
                headers: {Accept: 'application/json'}
            });
            if (!response.ok) throw new Error('Could not load activity');
            const resultPage = await response.json();
            if (reset) list.replaceChildren();
            (resultPage.data || []).forEach(event => appendEvent(list, event));
            if (reset && !(resultPage.data || []).length) {
                const empty = document.createElement('p');
                empty.className = 'empty';
                empty.textContent = 'No activity matches these filters.';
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

    async function loadSchedules() {
        const list = document.querySelector('#schedule-list');
        try {
            const response = await fetch(page.dataset.schedules, {headers: {Accept: 'application/json'}});
            if (!response.ok) throw new Error('Could not load schedules');
            const schedules = await response.json();
            document.querySelector('#planned-count').textContent = schedules.length + ' planned';
            list.replaceChildren();
            if (!schedules.length) {
                const empty = document.createElement('p');
                empty.className = 'empty';
                empty.textContent = 'No feeding times yet. Add one above.';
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
        if (connectionMode !== 'cloud') return;
        try {
            const response = await fetch(page.dataset.schedules + '/' + id, {
                method,
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: body ? JSON.stringify(body) : undefined
            });
            if (!response.ok) throw new Error('Could not update schedule');
            await loadSchedules();
            loadStatus();
        } catch (error) {
            showMessage(error.message);
        }
    }

    document.querySelector('#schedule-form').addEventListener('submit', async event => {
        event.preventDefault();
        if (connectionMode !== 'cloud') {
            showMessage('Switch to Cloud mode to manage schedules.');
            return;
        }
        const form = event.currentTarget;
        const values = new FormData(form);
        const days = values.getAll('days_of_week[]');
        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;
        try {
            const response = await fetch(page.dataset.schedules, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({
                    name: values.get('name'),
                    scheduled_time: values.get('scheduled_time'),
                    portion_g: Number(values.get('portion_g')),
                    days_of_week: days
                })
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Could not save this schedule.');
            form.reset();
            form.elements.portion_g.value = 25;
            showMessage('Feeding time saved.');
            await loadSchedules();
            await loadStatus();
        } catch (error) {
            showMessage(error.message);
        } finally {
            button.disabled = false;
        }
    });

    async function loadNotifications(quiet = false) {
        try {
            const response = await fetch(page.dataset.notifications, {headers: {Accept: 'application/json'}});
            if (!response.ok) return;
            const notifications = await response.json();
            const list = document.querySelector('#notification-list');
            list.replaceChildren();
            notifications.forEach(item => {
                const data = item.data || {};
                const row = document.createElement('div');
                row.className = 'feed-notice';
                const title = document.createElement('strong');
                title.textContent = data.title || 'Feeding update';
                const message = document.createElement('small');
                message.textContent = (data.message || '') + ' · ' + formatDate(item.created_at);
                row.append(title, message);
                list.append(row);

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
        } catch {
            // The durable activity remains available if notification polling is offline.
        }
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
        if (connectionMode === 'bluetooth') {
            if (!bluetooth || !bluetooth.isConnected()) {
                showMessage('Connect to the feeder in Settings first.');
                return;
            }
            const result = bluetooth.feed(Math.min(60000, Math.max(100, Math.round(portion * 80))));
            if (result && typeof result.catch === 'function') {
                result.catch(error => showMessage(error.message || 'Could not send the Bluetooth feed command.'));
            }
            showMessage('Bluetooth feed command sent · ' + portion + ' g estimate');
            return;
        }
        sending = true;
        feedButton.disabled = true;
        feedButton.querySelector('span').textContent = 'Sending';
        try {
            const response = await fetch(page.dataset.feed, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({portion_g: portion})
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Could not send the feed command.');
            showMessage('Feed command sent · ' + portion + ' g');
            await loadHistory(true);
        } catch (error) {
            showMessage(error.message);
        } finally {
            sending = false;
            feedButton.disabled = false;
            feedButton.querySelector('span').textContent = 'Feed now';
        }
    });

    setDarkMode(localStorage.getItem('feedsense-dark-mode') === 'on');
    document.querySelector('[data-mode="' + (connectionMode === 'bluetooth' ? 'bluetooth' : 'cloud') + '"]').classList.add('selected');
    updateModeUI();
    if (connectionMode === 'cloud') {
        loadHistory(true);
        loadSchedules();
        loadNotifications(true);
    }
    window.setInterval(() => { if (connectionMode === 'cloud') loadStatus(); }, 5000);
    window.setInterval(() => { if (connectionMode === 'cloud') loadNotifications(false); }, 8000);
    if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js', {scope: '/'}).catch(() => {});
})();
