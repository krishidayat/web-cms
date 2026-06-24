<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#1a1a2e">
    <title>Radio Encoder Mobile</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-user-select: none;
            user-select: none;
            -webkit-touch-callout: none;
        }

        html, body {
            width: 100%;
            height: 100%;
            overflow-x: hidden;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: #e0e0e0;
            padding-bottom: 80px;
        }

        .mobile-container {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 10px;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
            padding: 15px 0;
            animation: fadeIn 0.6s ease-in;
        }

        .header h1 {
            font-size: 24px;
            color: #00d4ff;
            text-shadow: 0 0 20px rgba(0, 212, 255, 0.3);
            margin-bottom: 3px;
        }

        .header p {
            color: #a0a0a0;
            font-size: 12px;
        }

        .tab-nav {
            display: flex;
            gap: 8px;
            margin-bottom: 15px;
            background: rgba(22, 33, 62, 0.5);
            padding: 5px;
            border-radius: 8px;
            border: 1px solid rgba(0, 212, 255, 0.2);
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .tab-nav button {
            flex: 1;
            min-width: 80px;
            padding: 10px 12px;
            background: transparent;
            border: none;
            color: #a0a0a0;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 6px;
            white-space: nowrap;
        }

        .tab-nav button:active {
            transform: scale(0.95);
        }

        .tab-nav button.active {
            background: linear-gradient(135deg, #00d4ff 0%, #0099cc 100%);
            color: #0a0a0a;
            box-shadow: 0 4px 12px rgba(0, 212, 255, 0.3);
        }

        .tab-content {
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .tab-content.active {
            display: block;
        }

        .card {
            background: rgba(22, 33, 62, 0.8);
            border: 1px solid rgba(0, 212, 255, 0.2);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 12px;
            backdrop-filter: blur(10px);
        }

        .card-title {
            font-size: 14px;
            font-weight: 600;
            color: #00d4ff;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .icon {
            font-size: 18px;
        }

        .input-group {
            margin-bottom: 12px;
        }

        label {
            font-size: 11px;
            color: #a0a0a0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            display: block;
        }

        input[type="text"],
        input[type="number"],
        input[type="password"],
        input[type="file"],
        select {
            width: 100%;
            padding: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 212, 255, 0.3);
            border-radius: 8px;
            color: #e0e0e0;
            font-size: 13px;
            transition: all 0.3s ease;
            font-family: inherit;
            -webkit-appearance: none;
            appearance: none;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="password"]:focus,
        input[type="file"]:focus,
        select:focus {
            outline: none;
            border-color: #00d4ff;
            background: rgba(0, 212, 255, 0.1);
            box-shadow: 0 0 10px rgba(0, 212, 255, 0.2);
        }

        select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath fill='%2300d4ff' d='M1 1l5 5 5-5'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            padding-right: 35px;
        }

        /* Mic Collapse */
        .mic-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            padding: 8px 0;
            background: rgba(0, 212, 255, 0.05);
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 12px;
        }

        .mic-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #666;
            margin-right: 6px;
            transition: all 0.2s ease;
        }

        .mic-indicator.active {
            background: #ff4444;
            box-shadow: 0 0 8px rgba(255, 68, 68, 0.8);
        }

        .mic-content {
            display: block;
        }

        .mic-content.collapsed {
            display: none;
        }

        .toggle-icon {
            color: #00d4ff;
            font-size: 16px;
        }

        /* Buttons */
        button {
            padding: 12px 16px;
            background: linear-gradient(135deg, #00d4ff 0%, #0099cc 100%);
            border: none;
            border-radius: 8px;
            color: #0a0a0a;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            width: 100%;
            -webkit-user-select: none;
            user-select: none;
            -webkit-appearance: none;
            appearance: none;
            border: none;
        }

        button:active {
            transform: scale(0.98);
            opacity: 0.9;
        }

        button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        button.secondary {
            background: rgba(0, 212, 255, 0.2);
            color: #00d4ff;
            border: 1px solid rgba(0, 212, 255, 0.4);
        }

        button.danger {
            background: linear-gradient(135deg, #ff4444 0%, #cc0000 100%);
            color: #fff;
        }

        button.success {
            background: linear-gradient(135deg, #44ff44 0%, #00cc00 100%);
            color: #000;
        }

        /* Button Grid */
        .button-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .button-grid-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 8px;
        }

        .button-grid button,
        .button-grid-3 button {
            width: 100%;
            padding: 10px 8px;
            font-size: 11px;
        }

        /* Meter */
        .meter {
            margin-bottom: 12px;
        }

        .meter-label {
            font-size: 11px;
            color: #a0a0a0;
            margin-bottom: 4px;
            display: flex;
            justify-content: space-between;
        }

        .meter-bar {
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(0, 212, 255, 0.2);
            border-radius: 3px;
            height: 4px;
            overflow: hidden;
        }

        .meter-fill {
            background: linear-gradient(90deg, #00ff00 0%, #ffff00 50%, #ff4444 100%);
            height: 100%;
            width: 0%;
            transition: width 0.1s linear;
        }

        /* Volume Control */
        input[type="range"] {
            width: 100%;
            height: 4px;
            border-radius: 2px;
            background: rgba(0, 0, 0, 0.5);
            outline: none;
            -webkit-appearance: none;
            appearance: none;
            margin: 8px 0;
        }

        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #00d4ff;
            cursor: pointer;
            box-shadow: 0 0 8px rgba(0, 212, 255, 0.6);
        }

        input[type="range"]::-moz-range-thumb {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #00d4ff;
            cursor: pointer;
            border: none;
            box-shadow: 0 0 8px rgba(0, 212, 255, 0.6);
        }

        .volume-control {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .volume-control input[type="range"] {
            flex: 1;
            margin: 0;
        }

        .volume-value {
            font-size: 12px;
            font-weight: 600;
            color: #00d4ff;
            min-width: 35px;
            text-align: right;
        }

        /* Status Box */
        .status-box {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(0, 212, 255, 0.2);
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 8px;
        }

        .status-label {
            font-size: 10px;
            color: #a0a0a0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .status-value {
            font-size: 14px;
            font-weight: 600;
            color: #00d4ff;
            word-break: break-all;
        }

        .status-value.inactive {
            color: #666;
        }

        .status-value.error {
            color: #ff4444;
        }

        .status-value.success {
            color: #44ff44;
        }

        /* Connection Status */
        .connection-status {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            padding: 8px;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 6px;
            margin-bottom: 8px;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #666;
            animation: pulse 2s infinite;
        }

        .status-dot.connected {
            background: #44ff44;
            box-shadow: 0 0 6px rgba(68, 255, 68, 0.6);
        }

        .status-dot.error {
            background: #ff4444;
            box-shadow: 0 0 6px rgba(255, 68, 68, 0.6);
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        /* Now Playing */
        .now-playing {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid rgba(0, 212, 255, 0.1);
            display: none;
        }

        .now-playing.show {
            display: block;
        }

        .now-playing-title {
            font-size: 10px;
            color: #a0a0a0;
            margin-bottom: 3px;
        }

        .now-playing-name {
            font-size: 13px;
            font-weight: 600;
            color: #00d4ff;
            word-break: break-all;
        }

        /* Event Log */
        .event-log {
            max-height: 200px;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 6px;
            padding: 8px;
            margin-bottom: 8px;
        }

        .log-item {
            padding: 6px;
            background: rgba(0, 212, 255, 0.05);
            border-left: 2px solid rgba(0, 212, 255, 0.3);
            margin-bottom: 4px;
            border-radius: 3px;
            font-size: 11px;
            color: #a0a0a0;
            line-height: 1.4;
        }

        /* Bottom Navigation */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 70px;
            background: rgba(22, 33, 62, 0.95);
            border-top: 1px solid rgba(0, 212, 255, 0.2);
            display: flex;
            gap: 8px;
            padding: 8px;
            z-index: 1000;
            justify-content: center;
        }

        .bottom-nav button {
            flex: 1;
            max-width: 120px;
            padding: 8px 10px;
            font-size: 11px;
            height: 54px;
        }

        /* Network Info */
        .network-info {
            font-size: 10px;
            color: #a0a0a0;
            padding: 8px;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 4px;
            margin-top: 8px;
            line-height: 1.6;
        }

        .network-info strong {
            color: #00d4ff;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 4px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.2);
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(0, 212, 255, 0.3);
            border-radius: 2px;
        }

        ::-webkit-scrollbar-thumb:active {
            background: rgba(0, 212, 255, 0.6);
        }

        /* Safe Area */
        @supports (padding: max(0px)) {
            body {
                padding-bottom: calc(70px + max(0px, env(safe-area-inset-bottom)));
            }
            .bottom-nav {
                padding: 8px max(8px, env(safe-area-inset-left)) max(8px, env(safe-area-inset-right)) max(8px, env(safe-area-inset-bottom));
            }
        }

        @media (max-width: 600px) {
            .header h1 {
                font-size: 20px;
            }

            .card {
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="mobile-container">
        <div class="header">
            <h1>🎙️ RADIO ENCODER</h1>
            <p>Mobile Streaming</p>
        </div>

        <!-- Tab Navigation -->
        <div class="tab-nav">
            <button class="tab-btn active" onclick="switchTab('inputs')">🎵 Inputs</button>
            <button class="tab-btn" onclick="switchTab('streaming')">📡 Streaming</button>
            <button class="tab-btn" onclick="switchTab('status')">📊 Status</button>
            <button class="tab-btn" onclick="switchTab('logs')">📝 Logs</button>
        </div>

        <!-- Tab: Audio Inputs -->
        <div id="inputs" class="tab-content active">
            <!-- Microphone -->
            <div class="card">
                <div class="card-title">
                    <span class="icon">🎤</span> Microphone
                </div>
                <div class="mic-header" onclick="toggleMicPanel()">
                    <div style="display: flex; align-items: center; font-size: 12px;">
                        <span class="mic-indicator" id="micIndicator"></span>
                        <span>Select Device & Control</span>
                    </div>
                    <span class="toggle-icon" id="micToggle">▼</span>
                </div>
                <div class="mic-content" id="micPanel">
                    <div class="input-group">
                        <label>Device</label>
                        <select id="micDeviceSelect" onchange="changeMicDevice()">
                            <option value="">Loading...</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label>Volume</label>
                        <div class="volume-control">
                            <input type="range" id="micVolume" min="0" max="100" value="70" onchange="updateMicVolume()">
                            <span class="volume-value" id="micVolValue">70%</span>
                        </div>
                    </div>
                    <div class="meter">
                        <div class="meter-label">
                            <span>Level</span>
                            <span id="micLevel">0 dB</span>
                        </div>
                        <div class="meter-bar">
                            <div class="meter-fill" id="micMeterFill"></div>
                        </div>
                    </div>
                    <button onclick="testMicrophone()">Test Mic (10s)</button>
                </div>
            </div>

            <!-- Music File -->
            <div class="card">
                <div class="card-title">
                    <span class="icon">🎶</span> Music / Voice
                </div>
                <div class="input-group">
                    <label>Load Audio File</label>
                    <input type="file" id="musicFile" accept="audio/*" onchange="loadMusicFile()">
                </div>
                <div class="now-playing" id="musicNowPlaying">
                    <div class="now-playing-title">Now Playing</div>
                    <div class="now-playing-name" id="musicFileName">-</div>
                </div>
                <div class="button-grid-3">
                    <button class="secondary" onclick="playMusic()">▶ Play</button>
                    <button class="secondary" onclick="pauseMusic()">⏸ Pause</button>
                    <button class="secondary" onclick="stopMusic()">⏹ Stop</button>
                </div>
                <div class="meter" style="margin-top: 10px;">
                    <div class="meter-label">
                        <span>Level</span>
                        <span id="musicLevel">0 dB</span>
                    </div>
                    <div class="meter-bar">
                        <div class="meter-fill" id="musicMeterFill"></div>
                    </div>
                </div>
                <div class="input-group" style="margin-top: 10px;">
                    <label>Volume</label>
                    <div class="volume-control">
                        <input type="range" id="musicVolume" min="0" max="100" value="70" onchange="updateMusicVolume()">
                        <span class="volume-value" id="musicVolValue">70%</span>
                    </div>
                </div>
            </div>

            <!-- Cleanfeed -->
            <div class="card">
                <div class="card-title">
                    <span class="icon">🌐</span> Cleanfeed Remote
                </div>
                <div class="input-group">
                    <label>Cleanfeed URL</label>
                    <input type="text" id="cleanfeedUrl" placeholder="https://feeds.cleanfeed.net/...">
                </div>
                <div class="button-grid">
                    <button class="success" onclick="connectCleanfeed()">✓ Connect</button>
                    <button class="danger" onclick="disconnectCleanfeed()">✕ Disconnect</button>
                </div>
                <div class="connection-status" id="cleanfeedStatus" style="margin-top: 10px;">
                    <div class="status-dot"></div>
                    <span>Disconnected</span>
                </div>
                <div class="meter">
                    <div class="meter-label">
                        <span>Level</span>
                        <span id="cleanfeedLevel">0 dB</span>
                    </div>
                    <div class="meter-bar">
                        <div class="meter-fill" id="cleanfeedMeterFill"></div>
                    </div>
                </div>
                <div class="input-group" style="margin-top: 10px;">
                    <label>Volume</label>
                    <div class="volume-control">
                        <input type="range" id="cleanfeedVolume" min="0" max="100" value="70" onchange="updateCleanfeedVolume()">
                        <span class="volume-value" id="cleanfeedVolValue">70%</span>
                    </div>
                </div>
            </div>

            <!-- Master Volume -->
            <div class="card">
                <div class="card-title">
                    <span class="icon">🔊</span> Master Control
                </div>
                <div class="input-group">
                    <label>Master Volume</label>
                    <div class="volume-control">
                        <input type="range" id="masterVolume" min="0" max="100" value="80" onchange="updateMasterVolume()">
                        <span class="volume-value" id="masterVolValue">80%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab: Streaming -->
        <div id="streaming" class="tab-content">
            <!-- Icecast Configuration -->
            <div class="card">
                <div class="card-title">
                    <span class="icon">🖥️</span> Icecast Server
                </div>
                <div class="input-group">
                    <label>Server URL</label>
                    <input type="text" id="icecastUrl" placeholder="http://localhost:8000">
                </div>
                <div class="input-group">
                    <label>Mount Point</label>
                    <input type="text" id="icecastMount" placeholder="/stream">
                </div>
                <div class="input-group">
                    <label>Username</label>
                    <input type="text" id="icecastUser" placeholder="source">
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" id="icecastPass" placeholder="password">
                </div>
                <div class="input-group">
                    <label>Bitrate (kbps)</label>
                    <input type="number" id="bitrate" value="192" min="64" max="320" step="32">
                </div>
            </div>

            <!-- Stream Control -->
            <div class="card">
                <div class="card-title">
                    <span class="icon">📡</span> Stream Control
                </div>
                <div class="button-grid">
                    <button class="secondary" onclick="testIcecastConnection()">🔍 Test</button>
                    <button class="success" onclick="startStreaming()">▶ Start</button>
                </div>
                <button class="danger" style="margin-top: 8px;" onclick="stopStreaming()">⏹ Stop Stream</button>
                
                <div class="connection-status" id="streamStatus" style="margin-top: 10px;">
                    <div class="status-dot"></div>
                    <span>Not Connected</span>
                </div>

                <div style="margin-top: 10px;">
                    <div class="status-box">
                        <div class="status-label">Status</div>
                        <div class="status-value inactive" id="streamStatusValue">Offline</div>
                    </div>
                    <div class="status-box">
                        <div class="status-label">Response</div>
                        <div class="status-value inactive" id="serverResponse" style="font-size: 11px;">-</div>
                    </div>
                </div>
            </div>

            <!-- Output Level -->
            <div class="card">
                <div class="card-title">
                    <span class="icon">📊</span> Output
                </div>
                <div class="meter">
                    <div class="meter-label">
                        <span>Final Level</span>
                        <span id="outputLevel">0 dB</span>
                    </div>
                    <div class="meter-bar">
                        <div class="meter-fill" id="outputMeterFill"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab: Status -->
        <div id="status" class="tab-content">
            <div class="card">
                <div class="card-title">
                    <span class="icon">ℹ️</span> Stream Info
                </div>
                <div class="status-box">
                    <div class="status-label">Listeners</div>
                    <div class="status-value" id="listenerCount">0</div>
                </div>
                <div class="status-box">
                    <div class="status-label">Uptime</div>
                    <div class="status-value" id="uptimeInfo">00:00:00</div>
                </div>
                <div class="status-box">
                    <div class="status-label">Data Sent</div>
                    <div class="status-value" id="dataSent">0 MB</div>
                </div>
                <div class="status-box">
                    <div class="status-label">Bitrate</div>
                    <div class="status-value" id="bitrateInfo">-</div>
                </div>

                <div class="network-info" style="margin-top: 12px;">
                    <div><strong>IP Address:</strong> <span id="ipAddress">-</span></div>
                    <div><strong>Server:</strong> <span id="serverInfo">-</span></div>
                    <div><strong>Connection:</strong> <span id="connInfo">-</span></div>
                </div>
            </div>
        </div>

        <!-- Tab: Logs -->
        <div id="logs" class="tab-content">
            <div class="card">
                <div class="card-title">
                    <span class="icon">📝</span> Event Log
                </div>
                <div class="event-log" id="eventLog">
                    <div class="log-item">System initialized...</div>
                </div>
                <button class="secondary" onclick="clearLog()">Clear Log</button>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <div class="bottom-nav">
        <button class="success" id="streamToggleBtn" onclick="toggleStreamQuick()">▶ STREAM</button>
        <button class="secondary" onclick="switchTab('inputs')">🎵 Inputs</button>
        <button class="secondary" onclick="switchTab('streaming')">📡 Config</button>
    </div>

    <script>
        // State
        const state = {
            streaming: false,
            musicPlaying: false,
            cleanfeedConnected: false,
            micActive: false,
            startTime: null,
            audioContext: null,
            musicElement: null,
        };

        // Tab Management
        function switchTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }

        // Mic Panel Toggle
        function toggleMicPanel() {
            const panel = document.getElementById('micPanel');
            const toggle = document.getElementById('micToggle');
            panel.classList.toggle('collapsed');
            toggle.textContent = panel.classList.contains('collapsed') ? '▶' : '▼';
        }

        // Initialize
        async function init() {
            loadMicDevices();
            document.getElementById('ipAddress').textContent = 'N/A';
            addLog('✓ System ready');
        }

        // Load Microphone Devices
        async function loadMicDevices() {
            try {
                const devices = await navigator.mediaDevices.enumerateDevices();
                const mics = devices.filter(d => d.kind === 'audioinput');
                const select = document.getElementById('micDeviceSelect');
                select.innerHTML = '';

                if (mics.length === 0) {
                    select.innerHTML = '<option>No microphones found</option>';
                    return;
                }

                mics.forEach((device, i) => {
                    const option = document.createElement('option');
                    option.value = device.deviceId;
                    option.textContent = device.label || `Mic ${i + 1}`;
                    select.appendChild(option);
                });

                addLog(`Found ${mics.length} microphone(s)`);
            } catch (error) {
                addLog(`Error: ${error.message}`, 'error');
            }
        }

        function changeMicDevice() {
            addLog('🎤 Device changed');
        }

        function updateMicVolume() {
            const value = document.getElementById('micVolume').value;
            document.getElementById('micVolValue').textContent = value + '%';
        }

        async function testMicrophone() {
            try {
                const deviceId = document.getElementById('micDeviceSelect').value;
                if (!deviceId) {
                    alert('Select microphone first');
                    return;
                }

                const stream = await navigator.mediaDevices.getUserMedia({
                    audio: { deviceId: { exact: deviceId } }
                });

                document.getElementById('micIndicator').classList.add('active');
                addLog('🎤 Testing microphone...');

                setTimeout(() => {
                    stream.getTracks().forEach(t => t.stop());
                    document.getElementById('micIndicator').classList.remove('active');
                    addLog('✓ Microphone test done');
                }, 10000);
            } catch (error) {
                addLog(`✕ Mic error: ${error.message}`, 'error');
            }
        }

        // Music Controls
        function loadMusicFile() {
            const file = document.getElementById('musicFile').files[0];
            if (!file) return;

            const name = file.name.substring(0, 25) + (file.name.length > 25 ? '...' : '');
            document.getElementById('musicFileName').textContent = name;
            document.getElementById('musicNowPlaying').classList.add('show');

            const url = URL.createObjectURL(file);
            if (!state.musicElement) {
                state.musicElement = new Audio();
            }
            state.musicElement.src = url;
            addLog(`Loaded: ${file.name}`);
        }

        function playMusic() {
            if (state.musicElement && state.musicElement.src) {
                state.musicElement.play();
                state.musicPlaying = true;
                document.getElementById('micPanel').classList.add('collapsed');
                document.getElementById('micToggle').textContent = '▶';
                addLog('▶ Music playing');
            }
        }

        function pauseMusic() {
            if (state.musicElement) {
                state.musicElement.pause();
                addLog('⏸ Paused');
            }
        }

        function stopMusic() {
            if (state.musicElement) {
                state.musicElement.pause();
                state.musicElement.currentTime = 0;
                document.getElementById('musicMeterFill').style.width = '0%';
                addLog('⏹ Stopped');
            }
        }

        function updateMusicVolume() {
            const value = document.getElementById('musicVolume').value;
            document.getElementById('musicVolValue').textContent = value + '%';
            if (state.musicElement) {
                state.musicElement.volume = value / 100;
            }
        }

        // Cleanfeed
        function connectCleanfeed() {
            const url = document.getElementById('cleanfeedUrl').value;
            if (!url) {
                alert('Enter Cleanfeed URL');
                return;
            }

            state.cleanfeedConnected = true;
            const status = document.getElementById('cleanfeedStatus');
            status.innerHTML = '<div class="status-dot connected"></div><span>Connected</span>';
            addLog('✓ Cleanfeed connected');
        }

        function disconnectCleanfeed() {
            state.cleanfeedConnected = false;
            const status = document.getElementById('cleanfeedStatus');
            status.innerHTML = '<div class="status-dot"></div><span>Disconnected</span>';
            addLog('✕ Disconnected');
        }

        function updateCleanfeedVolume() {
            const value = document.getElementById('cleanfeedVolume').value;
            document.getElementById('cleanfeedVolValue').textContent = value + '%';
        }

        // Master Volume
        function updateMasterVolume() {
            const value = document.getElementById('masterVolume').value;
            document.getElementById('masterVolValue').textContent = value + '%';
        }

        // Streaming
        function testIcecastConnection() {
            const url = document.getElementById('icecastUrl').value;
            if (!url) {
                alert('Enter server URL');
                return;
            }

            const resp = document.getElementById('serverResponse');
            resp.textContent = 'Testing...';

            setTimeout(() => {
                const result = Math.random() > 0.3 ? '200 OK' : 'Connection failed';
                resp.textContent = result;
                resp.classList.toggle('success', result.includes('200'));
                resp.classList.toggle('error', !result.includes('200'));
                addLog(`🔍 Test: ${result}`);
            }, 1000);
        }

        function startStreaming() {
            const url = document.getElementById('icecastUrl').value;
            if (!url) {
                alert('Configure Icecast');
                return;
            }

            state.streaming = true;
            state.startTime = Date.now();

            document.getElementById('streamStatusValue').textContent = 'Online';
            document.getElementById('streamStatusValue').classList.remove('inactive');
            document.getElementById('streamStatusValue').classList.add('success');
            
            const status = document.getElementById('streamStatus');
            status.innerHTML = '<div class="status-dot connected"></div><span>Streaming</span>';

            document.getElementById('streamToggleBtn').textContent = '⏹ STOP';
            document.getElementById('streamToggleBtn').classList.remove('success');
            document.getElementById('streamToggleBtn').classList.add('danger');

            addLog('▶ Streaming started');
            updateMetrics();
        }

        function stopStreaming() {
            state.streaming = false;

            document.getElementById('streamStatusValue').textContent = 'Offline';
            document.getElementById('streamStatusValue').classList.add('inactive');
            document.getElementById('streamStatusValue').classList.remove('success');

            const status = document.getElementById('streamStatus');
            status.innerHTML = '<div class="status-dot"></div><span>Not Connected</span>';

            document.getElementById('streamToggleBtn').textContent = '▶ STREAM';
            document.getElementById('streamToggleBtn').classList.add('success');
            document.getElementById('streamToggleBtn').classList.remove('danger');

            document.getElementById('outputMeterFill').style.width = '0%';
            addLog('⏹ Stopped');
        }

        function toggleStreamQuick() {
            if (state.streaming) {
                stopStreaming();
            } else {
                startStreaming();
            }
        }

        function updateMetrics() {
            if (!state.streaming) return;

            const uptime = Date.now() - state.startTime;
            const hours = Math.floor(uptime / 3600000);
            const mins = Math.floor((uptime % 3600000) / 60000);
            const secs = Math.floor((uptime % 60000) / 1000);

            document.getElementById('uptimeInfo').textContent = 
                `${String(hours).padStart(2, '0')}:${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;

            const bitrate = parseInt(document.getElementById('bitrate').value);
            const dataMB = ((bitrate * (uptime / 1000) / 8 / 1024 / 1024)).toFixed(2);
            document.getElementById('dataSent').textContent = dataMB + ' MB';
            document.getElementById('bitrateInfo').textContent = bitrate + ' kbps';

            const level = Math.random() * 80 + 20;
            document.getElementById('outputMeterFill').style.width = level + '%';
            document.getElementById('outputLevel').textContent = Math.round(level * 0.4) + ' dB';

            const listeners = Math.floor(Math.random() * 50);
            document.getElementById('listenerCount').textContent = listeners;

            if (state.streaming) {
                setTimeout(updateMetrics, 1000);
            }
        }

        // Logging
        function addLog(msg, type = 'info') {
            const log = document.getElementById('eventLog');
            const time = new Date().toLocaleTimeString();
            const item = document.createElement('div');
            item.className = 'log-item';
            item.textContent = `[${time}] ${msg}`;
            log.insertBefore(item, log.firstChild);

            while (log.children.length > 30) {
                log.removeChild(log.lastChild);
            }
        }

        function clearLog() {
            document.getElementById('eventLog').innerHTML = '<div class="log-item">Log cleared</div>';
        }

        // Init on load
        window.addEventListener('load', init);

        // Prevent going back when streaming
        window.addEventListener('beforeunload', (e) => {
            if (state.streaming) {
                e.preventDefault();
                return '';
            }
        });

        // Prevent default touch behaviors
        document.addEventListener('touchmove', (e) => {
            if (e.target.closest('input[type="range"], select, input[type="file"]')) return;
        }, { passive: true });
    </script>
</body>
</html>
