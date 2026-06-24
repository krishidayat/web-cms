<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radio Encoder Mobile - File Index</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: #e0e0e0;
            padding: 20px;
            line-height: 1.6;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        h1 {
            color: #00d4ff;
            text-align: center;
            margin-bottom: 10px;
            text-shadow: 0 0 20px rgba(0, 212, 255, 0.3);
        }
        .subtitle {
            text-align: center;
            color: #a0a0a0;
            margin-bottom: 30px;
        }
        .section {
            background: rgba(22, 33, 62, 0.8);
            border: 1px solid rgba(0, 212, 255, 0.2);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            backdrop-filter: blur(10px);
        }
        .section-title {
            color: #00d4ff;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .file-list {
            list-style: none;
        }
        .file-item {
            background: rgba(0, 0, 0, 0.3);
            padding: 12px;
            margin-bottom: 8px;
            border-left: 3px solid #00d4ff;
            border-radius: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .file-name {
            color: #00d4ff;
            font-weight: 600;
            word-break: break-all;
        }
        .file-desc {
            color: #a0a0a0;
            font-size: 13px;
            margin-top: 4px;
        }
        .file-size {
            color: #a0a0a0;
            font-size: 12px;
            white-space: nowrap;
            margin-left: 10px;
        }
        .badge {
            background: rgba(0, 212, 255, 0.2);
            color: #00d4ff;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            margin-left: 10px;
            white-space: nowrap;
        }
        .badge.recommended {
            background: rgba(68, 255, 68, 0.2);
            color: #44ff44;
        }
        .badge.important {
            background: rgba(255, 68, 68, 0.2);
            color: #ff4444;
        }
        .steps {
            background: rgba(0, 212, 255, 0.1);
            border: 1px solid rgba(0, 212, 255, 0.3);
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
        }
        .step {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
        }
        .step-num {
            background: #00d4ff;
            color: #0a0a0a;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            flex-shrink: 0;
        }
        .step-content {
            flex: 1;
        }
        .step-title {
            color: #00d4ff;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .step-desc {
            color: #a0a0a0;
            font-size: 14px;
        }
        a {
            color: #00d4ff;
            text-decoration: none;
            border-bottom: 1px solid #00d4ff;
        }
        a:hover {
            opacity: 0.8;
        }
        .button {
            display: inline-block;
            background: linear-gradient(135deg, #00d4ff 0%, #0099cc 100%);
            color: #0a0a0a;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 10px;
            transition: all 0.3s ease;
        }
        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 212, 255, 0.4);
        }
        .footer {
            text-align: center;
            color: #a0a0a0;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(0, 212, 255, 0.2);
        }
        .status {
            background: rgba(68, 255, 68, 0.1);
            border: 1px solid rgba(68, 255, 68, 0.3);
            color: #44ff44;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎙️ RADIO ENCODER MOBILE</h1>
        <p class="subtitle">Professional Audio Streaming Application</p>

        <div class="status">
            ✅ Status: Production Ready | 📦 Total: 12 Files | 🎯 Version: 1.0
        </div>

        <!-- Applications -->
        <div class="section">
            <div class="section-title">🚀 APPLICATIONS (Choose One)</div>
            <ul class="file-list">
                <li class="file-item">
                    <div style="flex: 1;">
                        <div class="file-name">radio-encoder-all-in-one.html <span class="badge recommended">⭐ RECOMMENDED</span></div>
                        <div class="file-desc">All-in-one PWA with service worker - Ready to use immediately</div>
                    </div>
                    <div class="file-size">41 KB</div>
                </li>
                <li class="file-item">
                    <div style="flex: 1;">
                        <div class="file-name">radio-encoder-mobile.html</div>
                        <div class="file-desc">Mobile-optimized standalone version</div>
                    </div>
                    <div class="file-size">39 KB</div>
                </li>
                <li class="file-item">
                    <div style="flex: 1;">
                        <div class="file-name">radio-encoder-pwa.html</div>
                        <div class="file-desc">PWA version (requires manifest.json + sw.js)</div>
                    </div>
                    <div class="file-size">40 KB</div>
                </li>
                <li class="file-item">
                    <div style="flex: 1;">
                        <div class="file-name">radio-encoder.html</div>
                        <div class="file-desc">Desktop/laptop version</div>
                    </div>
                    <div class="file-size">45 KB</div>
                </li>
            </ul>
        </div>

        <!-- Documentation -->
        <div class="section">
            <div class="section-title">📚 DOCUMENTATION</div>
            <ul class="file-list">
                <li class="file-item">
                    <div style="flex: 1;">
                        <div class="file-name">00_START_HERE.txt <span class="badge important">🔴 READ FIRST</span></div>
                        <div class="file-desc">Overview & recommended reading order</div>
                    </div>
                    <div class="file-size">21 KB</div>
                </li>
                <li class="file-item">
                    <div style="flex: 1;">
                        <div class="file-name">QUICK_START_5_MIN.md <span class="badge recommended">⭐ START HERE</span></div>
                        <div class="file-desc">5-minute instant setup guide</div>
                    </div>
                    <div class="file-size">4.2 KB</div>
                </li>
                <li class="file-item">
                    <div style="flex: 1;">
                        <div class="file-name">README.md</div>
                        <div class="file-desc">Complete reference manual (40+ pages)</div>
                    </div>
                    <div class="file-size">14 KB</div>
                </li>
                <li class="file-item">
                    <div style="flex: 1;">
                        <div class="file-name">PANDUAN_ANDROID.md</div>
                        <div class="file-desc">Panduan lengkap bahasa Indonesia</div>
                    </div>
                    <div class="file-size">7.6 KB</div>
                </li>
                <li class="file-item">
                    <div style="flex: 1;">
                        <div class="file-name">COMPLETE_PACKAGE_INFO.md</div>
                        <div class="file-desc">Complete package overview & technical details</div>
                    </div>
                    <div class="file-size">8.1 KB</div>
                </li>
                <li class="file-item">
                    <div style="flex: 1;">
                        <div class="file-name">FILES_SUMMARY.txt</div>
                        <div class="file-desc">This file - All files summary</div>
                    </div>
                    <div class="file-size">9 KB</div>
                </li>
            </ul>
        </div>

        <!-- Configuration -->
        <div class="section">
            <div class="section-title">⚙️ CONFIGURATION (Optional)</div>
            <ul class="file-list">
                <li class="file-item">
                    <div style="flex: 1;">
                        <div class="file-name">manifest.json</div>
                        <div class="file-desc">PWA manifest (only for PWA setup)</div>
                    </div>
                    <div class="file-size">3.7 KB</div>
                </li>
                <li class="file-item">
                    <div style="flex: 1;">
                        <div class="file-name">sw.js</div>
                        <div class="file-desc">Service Worker for offline support</div>
                    </div>
                    <div class="file-size">4.5 KB</div>
                </li>
            </ul>
        </div>

        <!-- Quick Start -->
        <div class="section">
            <div class="section-title">⚡ QUICK START (5 Minutes)</div>
            <div class="steps">
                <div class="step">
                    <div class="step-num">1</div>
                    <div class="step-content">
                        <div class="step-title">Read Quick Start</div>
                        <div class="step-desc">Open QUICK_START_5_MIN.md (5 minutes read)</div>
                    </div>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <div class="step-content">
                        <div class="step-title">Download App</div>
                        <div class="step-desc">Get radio-encoder-all-in-one.html</div>
                    </div>
                </div>
                <div class="step">
                    <div class="step-num">3</div>
                    <div class="step-content">
                        <div class="step-title">Open in Chrome</div>
                        <div class="step-desc">Right-click file → Open with Chrome</div>
                    </div>
                </div>
                <div class="step">
                    <div class="step-num">4</div>
                    <div class="step-content">
                        <div class="step-title">Install as PWA</div>
                        <div class="step-desc">Tap ⋮ (menu) → Install app</div>
                    </div>
                </div>
                <div class="step">
                    <div class="step-num">5</div>
                    <div class="step-content">
                        <div class="step-title">Setup & Broadcast</div>
                        <div class="step-desc">Configure microphone & Icecast, then start streaming!</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features -->
        <div class="section">
            <div class="section-title">✨ KEY FEATURES</div>
            <ul class="file-list">
                <li class="file-item">
                    <div>🎤 Microphone input with auto-collapse on music play</div>
                </li>
                <li class="file-item">
                    <div>🎶 Music/Voice file support (MP3, WAV, FLAC, OGG)</div>
                </li>
                <li class="file-item">
                    <div>🌐 Cleanfeed remote audio integration</div>
                </li>
                <li class="file-item">
                    <div>📡 Icecast streaming with test connection</div>
                </li>
                <li class="file-item">
                    <div>📊 Real-time metering & monitoring</div>
                </li>
                <li class="file-item">
                    <div>📱 PWA installable on Android/iOS</div>
                </li>
                <li class="file-item">
                    <div>🔌 Offline support (partial)</div>
                </li>
                <li class="file-item">
                    <div>💾 Event logging system</div>
                </li>
            </ul>
        </div>

        <!-- Support -->
        <div class="section">
            <div class="section-title">📞 NEED HELP?</div>
            <div style="color: #a0a0a0;">
                <p style="margin-bottom: 10px;"><strong style="color: #00d4ff;">Installation Issues?</strong> → Read QUICK_START_5_MIN.md</p>
                <p style="margin-bottom: 10px;"><strong style="color: #00d4ff;">Complete Guide?</strong> → Read PANDUAN_ANDROID.md (Indonesia) or README.md (English)</p>
                <p style="margin-bottom: 10px;"><strong style="color: #00d4ff;">Troubleshooting?</strong> → Check README.md Troubleshooting section</p>
                <p><strong style="color: #00d4ff;">All Files Overview?</strong> → Check 00_START_HERE.txt</p>
            </div>
        </div>

        <div class="footer">
            <p><strong>Version:</strong> 1.0 | <strong>Status:</strong> Production Ready ✅</p>
            <p><strong>Language:</strong> Indonesian & English</p>
            <p style="margin-top: 20px; color: #00d4ff; font-size: 18px;">🎙️ Happy Streaming! 📡🎵</p>
        </div>
    </div>
</body>
</html>
