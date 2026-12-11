<x-app-layout>
    <x-slot name="header">
        <div class="pond-header-slot">
            <div>
                <h2 class="pond-header-title">Feeder Monitoring</h2>
                <p class="pond-header-subtitle">
                    Live status of ESP32 feeders and pond names connected from the mobile app.
                </p>
            </div>
        </div>
    </x-slot>

    <style>
        .feeder-page {
            min-height: 100vh;
            padding: 28px 22px 44px;
            background: #F1F6FC;
            color: #1D2B3A;
        }
        .feeder-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }
        .pond-header-slot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            width: 100%;
            flex-wrap: wrap;
        }
        .pond-header-title {
            color: #142D4A;
            font-size: 21px;
            font-weight: 700;
            letter-spacing: -.02em;
        }
        .pond-header-subtitle {
            margin-top: 4px;
            color: #718399;
            font-size: 14px;
        }
        .feeder-panel {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(20, 45, 74, 0.05);
            overflow: hidden;
        }
        .feeder-panel-header {
            padding: 20px 24px;
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .feeder-panel-title {
            font-size: 17px;
            font-weight: 700;
            color: #142D4A;
        }
        .feeder-panel-sub {
            font-size: 13px;
            color: #64748B;
            margin-top: 2px;
        }
        .feeder-count-badge {
            padding: 6px 12px;
            border-radius: 999px;
            background: #EFF6FF;
            color: #1D4ED8;
            font-size: 13px;
            font-weight: 700;
        }
        .feeder-table-wrap {
            overflow-x: auto;
        }
        .feeder-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }
        .feeder-table thead th {
            padding: 13px 18px;
            background: #F8FAFC;
            color: #64748B;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            border-bottom: 1px solid #E2E8F0;
            white-space: nowrap;
        }
        .feeder-table tbody td {
            padding: 15px 18px;
            border-bottom: 1px solid #F1F5F9;
            vertical-align: middle;
        }
        .feeder-table tbody tr:last-child td {
            border-bottom: none;
        }
        .feeder-table tbody tr:hover {
            background: #F8FAFC;
        }
        .feeder-code {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 6px;
            background: #F1F5F9;
            color: #0F172A;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 12.5px;
        }
        .feeder-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }
        .feeder-badge-online {
            background: #DCFCE7;
            color: #166534;
        }
        .feeder-badge-sleep {
            background: #FEF3C7;
            color: #92400E;
        }
        .feeder-badge-offline {
            background: #F1F5F9;
            color: #475569;
        }
        .feeder-empty {
            padding: 40px 24px;
            text-align: center;
            color: #64748B;
            font-size: 14px;
        }
    </style>

    <div class="feeder-page">
        <div class="feeder-container">
            @if(session('success'))
                <div style="margin-bottom:16px;padding:12px 16px;border-radius:10px;background:#DCFCE7;color:#166534;font-weight:600;">
                    {{ session('success') }}
                </div>
            @endif

            <section class="feeder-panel">
                <div class="feeder-panel-header">
                    <div>
                        <h3 class="feeder-panel-title">Connected ESP32 Feeders</h3>
                        <p class="feeder-panel-sub">Each pond appears automatically once a user pairs and names an ESP32 in the FeedSense app.</p>
                    </div>
                    <span class="feeder-count-badge">
                        {{ $activeFeederPonds->count() }} {{ Str::plural('Feeder', $activeFeederPonds->count()) }}
                    </span>
                </div>

                <div class="feeder-table-wrap">
                    <table class="feeder-table">
                        <thead>
                            <tr>
                                <th>Pond Name</th>
                                @if(auth()->user()->isAdmin())
                                    <th>User</th>
                                @endif
                                <th>ESP32 Device ID</th>
                                <th>MAC Address</th>
                                <th>Wi-Fi / IP</th>
                                <th>Last Feed</th>
                                <th>Last Seen</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activeFeederPonds as $feederPond)
                                <tr>
                                    <td><strong>{{ $feederPond->pond_name }}</strong></td>
                                    @if(auth()->user()->isAdmin())
                                        <td>{{ $feederPond->owner_name }}</td>
                                    @endif
                                    <td><span class="feeder-code">{{ $feederPond->device_id }}</span></td>
                                    <td><span class="feeder-code">{{ $feederPond->mac ?? '—' }}</span></td>
                                    <td>
                                        @if($feederPond->wifi_ssid)
                                            <div><strong>{{ $feederPond->wifi_ssid }}</strong></div>
                                            @if($feederPond->ip)
                                                <div style="font-size:12px;color:#64748B;">{{ $feederPond->ip }}</div>
                                            @endif
                                        @else
                                            <span style="color:#94A3B8;">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($feederPond->last_feed)
                                            <strong>{{ $feederPond->last_feed->portion_g }} g</strong>
                                            <span style="color:#64748B;">({{ ucfirst($feederPond->last_feed->result) }})</span>
                                        @else
                                            <span style="color:#94A3B8;">No feeds yet</span>
                                        @endif
                                    </td>
                                    <td style="color:#64748B;white-space:nowrap;">
                                        {{ $feederPond->last_seen_at ? $feederPond->last_seen_at->timezone('Asia/Manila')->format('M d, h:i A') : 'Never' }}
                                    </td>
                                    <td>
                                        @if($feederPond->online)
                                            @if($feederPond->sleeping)
                                                <span class="feeder-badge feeder-badge-sleep">Online · Eco Sleep</span>
                                            @else
                                                <span class="feeder-badge feeder-badge-online">Online</span>
                                            @endif
                                        @else
                                            <span class="feeder-badge feeder-badge-offline">Offline</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}" class="feeder-empty">
                                        No ESP32 feeders paired yet. Sign into the FeedSense app to pair an ESP32 and name its pond.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
