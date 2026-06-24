<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebDJ - Radio Studio</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: #e0e0e0;
            min-height: 100vh;
            padding: 20px;
        }
        .container { 
            max-width: 500px; 
            width: 100%;
        }
        h1 { color: #00d4ff; text-align: center; margin-bottom: 20px; }
        
        .card {
            background: rgba(22, 33, 62, 0.8);
            border: 1px solid rgba(0, 212, 255, 0.3);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
        }
        
        .card-title {
            color: #00d4ff;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        
        .form-row {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }
        
        .form-group {
            flex: 1;
        }
        
        label { 
            display: block; 
            margin-bottom: 5px; 
            color: #a0a0a0; 
            font-size: 12px; 
        }
        
        input, select {
            width: 100%;
            padding: 10px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(0, 212, 255, 0.3);
            border-radius: 6px;
            color: #fff;
            font-size: 14px;
        }
        
        input:disabled {
            opacity: 0.5;
        }
        
        .status {
            padding: 15px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            text-align: center;
        }
        .disconnected { background: rgba(255,0,0,0.2); color: #ff4757; }
        .connecting { background: rgba(255,200,0,0.2); color: #ffd700; }
        .connected { background: rgba(0,255,0,0.2); color: #00ff00; }
        .error { background: rgba(255,0,0,0.3); color: #ff4757; }
        
        .meter {
            height: 20px;
            background: rgba(0,0,0,0.3);
            border-radius: 10px;
            overflow: hidden;
            margin: 10px 0;
        }
        .meter-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #00ff00, #ffff00, #ff0000);
            transition: width 0.1s;
        }
        
        .log-box {
            background: rgba(0,0,0,0.5);
            border-radius: 8px;
            padding: 10px;
            height: 120px;
            overflow-y: auto;
            font-family: monospace;
            font-size: 11px;
            color: #888;
        }
        
        .log-entry { margin-bottom: 3px; }
        .log-info { color: #00d4ff; }
        .log-error { color: #ff4757; }
        .log-success { color: #00ff00; }
        
        button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 10px;
        }
        .start-btn { background: #00d4ff; color: #1a1a2e; }
        .stop-btn { background: #ff4757; color: #fff; }
        .restart-btn { background: #ffa500; color: #1a1a2e; }
        .toggle-btn {
            background: transparent;
            border: 1px solid #666;
            color: #888;
            padding: 8px;
            font-size: 12px;
            width: auto;
            margin-bottom: 0;
            margin-right: 5px;
        }
        
        .hidden { display: none; }
        
        .info { color: #666; font-size: 12px; text-align: center; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎙️ WebDJ Studio</h1>
        
        <div class="card">
            <div class="form-row">
                <button class="toggle-btn" onclick="toggleSettings()">⚙️ Settings</button>
                <button class="toggle-btn" onclick="toggleLog()">📋 Log</button>
            </div>
            
            <div id="settingsPanel" class="hidden">
                <div class="form-row">
                    <div class="form-group">
                        <label>Server</label>
                        <input type="text" id="server" value="kbrbaik.live">
                    </div>
                    <div class="form-group">
                        <label>Icecast Port</label>
                        <input type="number" id="port" value="8000">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Mount</label>
                        <select id="mount">
                            <option value="/live">/live</option>
                            <option value="/mobile">/mobile</option>
                            <option value="/main">/main</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" id="password" value="a7c3f9e2d4b8a1c5f6e9d3b7a2c8f4e1">
                    </div>
                </div>
                <button class="restart-btn" onclick="restartServer()">🔄 Restart Server</button>
            </div>
            
            <div id="logPanel" class="hidden">
                <div class="log-box" id="logBox"></div>
            </div>
        </div>
        
        <div class="card">
            <div id="status" class="status disconnected">● Offline</div>
            <div class="meter">
                <div id="meter" class="meter-fill"></div>
            </div>
        </div>
        
        <button id="startBtn" class="start-btn" onclick="startStreaming()">▶ GO LIVE</button>
        <button id="stopBtn" class="stop-btn" onclick="stopStreaming()" disabled>⏹ STOP</button>
        
        <p class="info">Buka dari browser dengan HTTPS untuk akses microphone</p>
    </div>

    <script>
        let ws = null;
        let processor = null;
        let audioCtx = null;
        let source = null;
        let stream = null;
        let isStreaming = false;
        
        function log(msg, type = 'info') {
            const box = document.getElementById('logBox');
            const time = new Date().toLocaleTimeString();
            box.innerHTML += `<div class="log-entry log-${type}">[${time}] ${msg}</div>`;
            box.scrollTop = box.scrollHeight;
        }
        
        function toggleSettings() {
            document.getElementById('settingsPanel').classList.toggle('hidden');
        }
        
        function toggleLog() {
            document.getElementById('logPanel').classList.toggle('hidden');
        }
        
        function setStatus(status, text) {
            document.getElementById('status').className = 'status ' + status;
            document.getElementById('status').textContent = text;
        }
        
        function restartServer() {
            const server = document.getElementById('server').value;
            const port = document.getElementById('port').value;
            const mount = document.getElementById('mount').value;
            const password = document.getElementById('password').value;
            
            log('Updating config and restarting...', 'info');
            
            fetch('/ws-api/config', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    host: 'localhost',
                    port: parseInt(port),
                    user: 'source',
                    pass: password,
                    mount: mount
                })
            })
            .then(r => r.json())
            .then(data => {
                log('Config updated, restarting FFmpeg...', 'info');
                return fetch('/ws-api/restart', { method: 'POST' });
            })
            .then(() => {
                log('Server restarted successfully', 'success');
                setStatus('disconnected', '● Offline - Ready');
            })
            .catch(err => {
                log('Restart error: ' + err.message, 'error');
            });
        }
        
        async function startStreaming() {
            const server = document.getElementById('server').value;
            const port = document.getElementById('port').value;
            const mount = document.getElementById('mount').value;
            const password = document.getElementById('password').value;
            
            log(`Connecting ke ${server}:${port}${mount}`, 'info');
            log(`Password: ${password.substring(0, 4)}...`, 'info');
            
            try {
                ws = new WebSocket('wss://kbrbaik.live/ws');
                
                ws.onopen = async () => {
                    log('WebSocket connected', 'success');
                    setStatus('connecting', '⏳ Connecting...');
                    
                    try {
                        stream = await navigator.mediaDevices.getUserMedia({ 
                            audio: {
                                echoCancellation: false,
                                noiseSuppression: false,
                                autoGainControl: false
                            } 
                        });
                    } catch (e) {
                        log('Microphone error: ' + e.message, 'error');
                        alert('Microphone error: ' + e.message);
                        ws.close();
                        return;
                    }
                    
                    audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                    source = audioCtx.createMediaStreamSource(stream);
                    processor = audioCtx.createScriptProcessor(4096, 1, 1);
                    
                    processor.onaudioprocess = (e) => {
                        if (!isStreaming) return;
                        
                        const input = e.inputBuffer.getChannelData(0);
                        const buffer = new ArrayBuffer(input.length * 2);
                        const view = new DataView(buffer);
                        
                        for (let i = 0; i < input.length; i++) {
                            let s = Math.max(-1, Math.min(1, input[i]));
                            view.setInt16(i * 2, s * 0x7fff, true);
                        }
                        
                        if (ws.readyState === WebSocket.OPEN) {
                            ws.send(buffer);
                        }
                        
                        let sum = 0;
                        for (let i = 0; i < input.length; i++) {
                            sum += Math.abs(input[i]);
                        }
                        let avg = sum / input.length;
                        document.getElementById('meter').style.width = Math.min(100, avg * 500) + '%';
                    };
                    
                    source.connect(processor);
                    processor.connect(audioCtx.destination);
                    
                    isStreaming = true;
                    setStatus('connected', '● ON AIR');
                    document.getElementById('startBtn').disabled = true;
                    document.getElementById('stopBtn').disabled = false;
                    log('Streaming ON AIR!', 'success');
                };
                
                ws.onclose = () => {
                    log('WebSocket disconnected', 'error');
                    setStatus('disconnected', '● Offline');
                };
                
                ws.onerror = (err) => {
                    log('WebSocket error', 'error');
                    setStatus('error', '● Error');
                };
                
            } catch (err) {
                log('Error: ' + err.message, 'error');
                alert('Error: ' + err.message);
            }
        }

        function stopStreaming() {
            isStreaming = false;
            
            if (processor) {
                processor.disconnect();
                processor = null;
            }
            if (source) {
                source.disconnect();
                source = null;
            }
            if (audioCtx) {
                audioCtx.close();
                audioCtx = null;
            }
            if (stream) {
                stream.getTracks().forEach(t => t.stop());
                stream = null;
            }
            if (ws) {
                ws.close();
                ws = null;
            }
            
            setStatus('disconnected', '● Offline');
            document.getElementById('startBtn').disabled = false;
            document.getElementById('stopBtn').disabled = true;
            document.getElementById('meter').style.width = '0%';
            log('Streaming stopped', 'info');
        }
        
        log('WebDJ Studio loaded - Ready!', 'info');
        
        fetch('/ws-api/status')
            .then(r => r.json())
            .then(data => {
                log(`FFmpeg: ${data.ffmpegRunning ? 'Running' : 'Idle'}`, data.ffmpegRunning ? 'success' : 'info');
                log(`Mount: ${data.config.mount}`, 'info');
            })
            .catch(e => log('Cannot get status', 'error'));
    </script>
</body>
</html>
