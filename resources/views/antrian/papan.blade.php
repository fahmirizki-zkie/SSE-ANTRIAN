<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Papan Antrian</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            min-height: 100vh;
            color: #e2e8f0;
            overflow: hidden;
        }

        .container {
            height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 2rem;
        }

        header {
            text-align: center;
            margin-bottom: 2rem;
        }

        h1 {
            font-size: 3rem;
            font-weight: 700;
            color: #f1f5f9;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        .subtitle {
            color: #94a3b8;
            font-size: 1.2rem;
        }

        .main-display {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            border: 1px solid rgba(148, 163, 184, 0.1);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            padding: 4rem;
            position: relative;
            overflow: hidden;
        }

        .main-display::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(71, 85, 105, 0.1) 0%, transparent 70%);
            animation: rotate 30s linear infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .content {
            position: relative;
            z-index: 1;
            text-align: center;
            width: 100%;
        }

        .label {
            font-size: 1.5rem;
            font-weight: 600;
            color: #94a3b8;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        .nomor-display {
            font-size: 12rem;
            font-weight: 700;
            color: #f1f5f9;
            line-height: 1;
            margin: 1rem 0;
            text-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }

        .nama-display {
            font-size: 3.5rem;
            font-weight: 600;
            color: #cbd5e1;
            margin-top: 2rem;
            padding: 1rem 2rem;
            background: rgba(15, 23, 42, 0.5);
            border-radius: 20px;
            border: 1px solid rgba(148, 163, 184, 0.1);
        }

        .waiting-message {
            font-size: 2rem;
            color: #64748b;
            font-style: italic;
        }

        .status-bar {
            margin-top: 2rem;
            display: flex;
            justify-content: center;
            gap: 2rem;
        }

        .status-item {
            background: rgba(15, 23, 42, 0.5);
            padding: 1rem 2rem;
            border-radius: 15px;
            border: 1px solid rgba(148, 163, 184, 0.1);
        }

        .status-item .label-small {
            font-size: 0.9rem;
            color: #94a3b8;
            margin-bottom: 0.5rem;
        }

        .status-item .value {
            font-size: 2rem;
            font-weight: 700;
            color: #f1f5f9;
        }

        .indicator {
            position: absolute;
            top: 2rem;
            right: 2rem;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #22c55e;
            animation: blink 2s ease-in-out infinite;
            box-shadow: 0 0 20px rgba(34, 197, 94, 0.5);
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        .click-notice {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(30, 41, 59, 0.95);
            padding: 3rem;
            border-radius: 20px;
            text-align: center;
            z-index: 1000;
            border: 2px solid rgba(148, 163, 184, 0.2);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
        }

        .click-notice h2 {
            font-size: 2rem;
            color: #f1f5f9;
            margin-bottom: 1rem;
        }

        .click-notice p {
            font-size: 1.2rem;
            color: #94a3b8;
            margin-bottom: 2rem;
        }

        .click-notice button {
            padding: 1rem 3rem;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #475569 0%, #334155 100%);
            color: #f1f5f9;
            font-size: 1.2rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .click-notice button:hover {
            background: linear-gradient(135deg, #334155 0%, #1e293b 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        }

        .hidden {
            display: none;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
            }
            
            .nomor-display {
                font-size: 6rem;
            }
            
            .nama-display {
                font-size: 2rem;
            }
            
            .status-bar {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Notice untuk aktivasi suara -->
    <div id="clickNotice" class="click-notice">
        <h2>🔊 Aktivasi Suara</h2>
        <p>Klik tombol di bawah untuk mengaktifkan suara panggilan</p>
        <button onclick="aktivasiSuara()">Aktifkan Suara</button>
    </div>

    <div class="container">
        <header>
            <h1>📺 Papan Antrian</h1>
            <p class="subtitle">Mohon Perhatikan Nomor Anda</p>
        </header>

        <div class="main-display">
            <div class="indicator"></div>
            
            <div class="content">
                <div class="label">Nomor Antrian</div>
                
                <div id="display">
                    <div class="waiting-message">Menunggu Panggilan...</div>
                </div>

                <div class="status-bar">
                    <div class="status-item">
                        <div class="label-small">Sisa Antrian</div>
                        <div class="value" id="sisaAntrian">0</div>
                    </div>
                    <div class="status-item">
                        <div class="label-small">Terlambat</div>
                        <div class="value" id="jumlahTerlambat">0</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Audio ting-tong (akan dimainkan sebelum TTS) -->
    <audio id="audioTingdong" preload="none">
        <source src="/sounds/tingdong.mp3" type="audio/mpeg">
    </audio>

    <script>
        let eventSource;
        let suaraAktif = false;
        let nomorTerakhir = null;
        let reconnectAttempts = 0;
        const maxReconnectAttempts = 5;

        // Aktivasi suara (diperlukan user gesture)
        function aktivasiSuara() {
            suaraAktif = true;
            document.getElementById('clickNotice').classList.add('hidden');
            
            // Test suara
            const testUtterance = new SpeechSynthesisUtterance('Suara berhasil diaktifkan');
            testUtterance.lang = 'id-ID';
            testUtterance.volume = 0.5;
            window.speechSynthesis.speak(testUtterance);
        }

        // Inisialisasi SSE
        function initSSE() {
            if (eventSource) {
                eventSource.close();
            }

            try {
                eventSource = new EventSource('/sse/antrian');

                eventSource.addEventListener('queue-update', function(event) {
                    try {
                        const data = JSON.parse(event.data);
                        updateDisplay(data);
                        reconnectAttempts = 0; // Reset counter on success
                    } catch (e) {
                        console.error('Error parsing SSE data:', e);
                    }
                });

                eventSource.addEventListener('open', function() {
                    console.log('SSE connected');
                    reconnectAttempts = 0;
                });

                eventSource.onerror = function(error) {
                    console.log('SSE error, attempting to reconnect...');
                    
                    if (reconnectAttempts < maxReconnectAttempts) {
                        reconnectAttempts++;
                        setTimeout(() => {
                            console.log(`Reconnect attempt ${reconnectAttempts}`);
                            initSSE();
                        }, 2000 * reconnectAttempts); // Exponential backoff
                    } else {
                        console.error('Max reconnection attempts reached');
                        // Show error to user
                        const displayDiv = document.getElementById('display');
                        displayDiv.innerHTML = '<div class="waiting-message">⚠️ Koneksi terputus. Refresh halaman.</div>';
                    }
                };
            } catch (e) {
                console.error('Error initializing SSE:', e);
            }
        }

        // Update tampilan papan
        function updateDisplay(data) {
            const displayDiv = document.getElementById('display');
            const sisaAntrianEl = document.getElementById('sisaAntrian');
            const jumlahTerlambatEl = document.getElementById('jumlahTerlambat');

            // Update status bar
            sisaAntrianEl.textContent = data.antrian ? data.antrian.length : 0;
            jumlahTerlambatEl.textContent = data.terlambat ? data.terlambat.length : 0;

            // Update display utama
            if (data.sedang_dipanggil) {
                const nomor = data.sedang_dipanggil.nomor;
                const nama = data.sedang_dipanggil.nama;

                displayDiv.innerHTML = `
                    <div class="nomor-display">${nomor}</div>
                    <div class="nama-display">${nama}</div>
                `;

                // Panggil suara jika nomor berubah
                if (suaraAktif && nomorTerakhir !== nomor) {
                    bunyikanPanggilan(nomor, nama);
                    nomorTerakhir = nomor;
                }
            } else {
                displayDiv.innerHTML = '<div class="waiting-message">Menunggu Panggilan...</div>';
                nomorTerakhir = null;
            }
        }

        // Bunyikan suara panggilan
        function bunyikanPanggilan(nomor, nama) {
            const audio = document.getElementById('audioTingdong');
            
            // Mainkan audio ting-tong
            audio.currentTime = 0;
            audio.play().catch(err => {
                console.log('Audio ting-tong tidak dapat dimainkan:', err);
                // Langsung ke TTS jika audio gagal
                bacaTTS(nomor, nama);
            });

            // Setelah ting-tong selesai, baca TTS
            audio.onended = function() {
                bacaTTS(nomor, nama);
            };
        }

        // Text-to-Speech
        function bacaTTS(nomor, nama) {
            // Cancel jika ada yang sedang berbicara
            window.speechSynthesis.cancel();

            const pesan = new SpeechSynthesisUtterance(
                `Nomor antrian ${nomor}. ${nama}, silakan masuk.`
            );
            
            pesan.lang = 'id-ID';
            pesan.rate = 0.85;  // Kecepatan bicara (0.1 - 10)
            pesan.pitch = 1.0;  // Nada suara (0 - 2)
            pesan.volume = 1.0; // Volume (0 - 1)

            // Event listeners (opsional, untuk debugging)
            pesan.onstart = function() {
                console.log('TTS dimulai');
            };

            pesan.onend = function() {
                console.log('TTS selesai');
            };

            pesan.onerror = function(event) {
                console.error('TTS error:', event);
            };

            window.speechSynthesis.speak(pesan);
        }

        // Inisialisasi saat halaman load
        window.addEventListener('DOMContentLoaded', () => {
            initSSE();
        });

        // Cleanup saat halaman ditutup
        window.addEventListener('beforeunload', () => {
            if (eventSource) {
                eventSource.close();
            }
            window.speechSynthesis.cancel();
        });
    </script>
</body>
</html>
