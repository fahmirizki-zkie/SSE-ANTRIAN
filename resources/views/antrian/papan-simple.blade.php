<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Papan Antrian (Simple)</title>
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
            padding: 1.5rem;
        }

        header {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #f1f5f9;
            margin-bottom: 0.5rem;
        }

        .subtitle {
            color: #94a3b8;
            font-size: 0.95rem;
        }

        .grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1rem;
            flex: 1;
        }

        .main-display {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: rgba(30, 41, 59, 0.8);
            border-radius: 20px;
            padding: 2rem;
            position: relative;
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .card {
            background: rgba(30, 41, 59, 0.8);
            border-radius: 15px;
            padding: 1.5rem;
            border: 1px solid rgba(148, 163, 184, 0.1);
        }

        .card h2 {
            font-size: 0.95rem;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .label {
            font-size: 1rem;
            color: #94a3b8;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }

        .nomor-display {
            font-size: 7rem;
            font-weight: 700;
            color: #f1f5f9;
            margin: 0.5rem 0;
            line-height: 1;
        }

        .nama-display {
            font-size: 2rem;
            color: #cbd5e1;
            margin-top: 1rem;
            padding: 0.75rem 1.5rem;
            background: rgba(15, 23, 42, 0.5);
            border-radius: 12px;
        }

        .waiting-message {
            font-size: 1.3rem;
            color: #64748b;
            font-style: italic;
        }

        .status-bar {
            margin-top: 1.5rem;
            display: flex;
            gap: 1.5rem;
        }

        .status-item {
            background: rgba(15, 23, 42, 0.5);
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
        }

        .status-item .label-small {
            font-size: 0.8rem;
            color: #94a3b8;
            margin-bottom: 0.25rem;
        }

        .status-item .value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #f1f5f9;
        }

        .indicator {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #22c55e;
            animation: blink 2s ease-in-out infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        .btn {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 0.75rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #475569 0%, #334155 100%);
            color: #f1f5f9;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #334155 0%, #1e293b 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .btn-danger {
            background: linear-gradient(135deg, #7f1d1d 0%, #991b1b 100%);
            color: #fecaca;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #991b1b 0%, #b91c1c 100%);
            transform: translateY(-2px);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .list {
            list-style: none;
            max-height: 200px;
            overflow-y: auto;
        }

        .list-item {
            background: rgba(15, 23, 42, 0.5);
            padding: 0.75rem;
            margin-bottom: 0.5rem;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(148, 163, 184, 0.1);
        }

        .list-item .nomor {
            font-size: 1.2rem;
            font-weight: 700;
            color: #f1f5f9;
            min-width: 50px;
        }

        .list-item .nama {
            flex: 1;
            color: #cbd5e1;
            font-size: 0.95rem;
            padding: 0 0.5rem;
        }

        .list-item .btn-small {
            padding: 0.4rem 0.75rem;
            font-size: 0.8rem;
        }

        .empty {
            text-align: center;
            padding: 1.5rem;
            color: #64748b;
            font-style: italic;
            font-size: 0.9rem;
        }

        .badge {
            display: inline-block;
            padding: 0.25rem 0.6rem;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            background: rgba(71, 85, 105, 0.3);
            color: #cbd5e1;
            margin-left: 0.5rem;
        }

        @media (max-width: 1024px) {
            .grid {
                grid-template-columns: 1fr;
            }
            
            .nomor-display {
                font-size: 5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>📺 Papan Antrian + Kontrol</h1>
            <p class="subtitle">
                Layar Antrian dengan Tombol Panggil
                <span id="suaraStatus" style="margin-left: 1rem; padding: 0.25rem 0.75rem; background: rgba(239, 68, 68, 0.2); border-radius: 12px; font-size: 0.85rem; color: #fca5a5;">
                    🔇 Klik di mana saja untuk aktifkan suara
                </span>
            </p>
        </header>

        <div class="grid">
            <!-- Layar Utama -->
            <div class="main-display">
                <div class="indicator"></div>
                
                <div class="label">Nomor Antrian</div>
                
                <div id="display">
                    <div class="waiting-message">Memuat...</div>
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

            <!-- Sidebar Kontrol -->
            <div class="sidebar">
                <!-- Kontrol Utama -->
                <div class="card">
                    <h2>🎛️ Kontrol</h2>
                    <button class="btn btn-primary" id="btnPanggil" onclick="panggilBerikutnya()">
                        📢 Panggil Berikutnya
                    </button>
                    <button class="btn btn-danger" id="btnTerlambat" onclick="tandaiTerlambat()" style="display:none;">
                        ⏰ Tandai Terlambat
                    </button>
                </div>

                <!-- Daftar Antrian -->
                <div class="card" style="flex: 1; display: flex; flex-direction: column;">
                    <h2>📋 Antrian <span class="badge" id="badgeAntrian">0</span></h2>
                    <ul class="list" id="listAntrian" style="flex: 1;">
                        <li class="empty">Tidak ada antrian</li>
                    </ul>
                </div>

                <!-- Daftar Terlambat -->
                <div class="card">
                    <h2>⏱️ Terlambat <span class="badge" id="badgeTerlambat">0</span></h2>
                    <ul class="list" id="listTerlambat">
                        <li class="empty">Tidak ada</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        let nomorTerakhir = null;
        let suaraAktif = false;
        let voicesLoaded = false;
        let selectedVoice = null;

        // Load voices dan pilih "Microsoft Gadis Online"
        function loadVoices() {
            const voices = window.speechSynthesis.getVoices();
            
            if (voices.length === 0 && !voicesLoaded) {
                // Voices belum load, coba lagi
                return;
            }
            
            voicesLoaded = true;
            
            // Cari voice "Microsoft Gadis Online"
            selectedVoice = voices.find(voice => 
                voice.name.includes('Gadis')
            );
            
            // Fallback ke voice Indonesia lain
            if (!selectedVoice) {
                selectedVoice = voices.find(voice => 
                    voice.lang === 'id-ID' || voice.lang.includes('id')
                );
            }
            
            if (selectedVoice) {
                console.log('Voice dipilih:', selectedVoice.name);
            } else {
                console.warn('Voice Indonesia tidak ditemukan');
            }
        }

        // Event untuk load voices
        if (window.speechSynthesis.onvoiceschanged !== undefined) {
            window.speechSynthesis.onvoiceschanged = loadVoices;
        }
        
        // Load voices pertama kali
        loadVoices();

        // Aktivasi suara saat pertama kali user interact
        document.addEventListener('click', function() {
            if (!suaraAktif) {
                suaraAktif = true;
                console.log('Suara telah diaktifkan');
                
                // Pastikan voices sudah load
                if (!voicesLoaded) {
                    loadVoices();
                }
                
                // Update indicator
                const statusEl = document.getElementById('suaraStatus');
                if (statusEl) {
                    statusEl.innerHTML = '🔊 Suara aktif (Microsoft Gadis)';
                    statusEl.style.background = 'rgba(34, 197, 94, 0.2)';
                    statusEl.style.color = '#86efac';
                }
                
                // Test suara
                const testMsg = new SpeechSynthesisUtterance('Suara berhasil diaktifkan');
                
                if (selectedVoice) {
                    testMsg.voice = selectedVoice;
                }
                
                testMsg.lang = 'id-ID';
                testMsg.rate = 0.9;
                testMsg.volume = 0.7;
                window.speechSynthesis.speak(testMsg);
            }
        }, { once: true });

        // Fetch data dari server
        async function fetchData() {
            try {
                const response = await fetch('/test/cache');
                const result = await response.json();
                updateDisplay(result.data);
            } catch (error) {
                console.error('Error fetching data:', error);
            }
        }

        // Update tampilan
        function updateDisplay(data) {
            const displayDiv = document.getElementById('display');
            const sisaAntrianEl = document.getElementById('sisaAntrian');
            const jumlahTerlambatEl = document.getElementById('jumlahTerlambat');
            const btnTerlambat = document.getElementById('btnTerlambat');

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

                btnTerlambat.style.display = 'block';
                
                // Bunyikan suara jika nomor berubah
                if (suaraAktif && nomorTerakhir !== nomor) {
                    bunyikanSuara(nomor, nama);
                }
                
                nomorTerakhir = nomor;
            } else {
                displayDiv.innerHTML = '<div class="waiting-message">Menunggu Panggilan...</div>';
                btnTerlambat.style.display = 'none';
                nomorTerakhir = null;
            }

            // Update list antrian
            const listAntrian = document.getElementById('listAntrian');
            const badgeAntrian = document.getElementById('badgeAntrian');
            
            if (data.antrian && data.antrian.length > 0) {
                listAntrian.innerHTML = data.antrian.map(item => `
                    <li class="list-item">
                        <span class="nomor">${item.nomor}</span>
                        <span class="nama">${item.nama}</span>
                    </li>
                `).join('');
                badgeAntrian.textContent = data.antrian.length;
            } else {
                listAntrian.innerHTML = '<li class="empty">Tidak ada</li>';
                badgeAntrian.textContent = '0';
            }

            // Update list terlambat
            const listTerlambat = document.getElementById('listTerlambat');
            const badgeTerlambat = document.getElementById('badgeTerlambat');
            
            if (data.terlambat && data.terlambat.length > 0) {
                listTerlambat.innerHTML = data.terlambat.map(item => `
                    <li class="list-item">
                        <span class="nomor">${item.nomor}</span>
                        <span class="nama">${item.nama}</span>
                        <button class="btn btn-primary btn-small" onclick="panggilTerlambat(${item.nomor})">
                            📢
                        </button>
                    </li>
                `).join('');
                badgeTerlambat.textContent = data.terlambat.length;
            } else {
                listTerlambat.innerHTML = '<li class="empty">Tidak ada</li>';
                badgeTerlambat.textContent = '0';
            }
        }

        // Bunyikan suara TTS
        function bunyikanSuara(nomor, nama) {
            // Cancel suara sebelumnya jika ada
            window.speechSynthesis.cancel();

            const pesan = new SpeechSynthesisUtterance(
                `Nomor antrian ${nomor}. ${nama}, silakan masuk.`
            );
            
            // Gunakan voice yang sudah dipilih (Microsoft Gadis Online)
            if (selectedVoice) {
                pesan.voice = selectedVoice;
                console.log('Menggunakan voice:', selectedVoice.name);
            }
            
            pesan.lang = 'id-ID';
            pesan.rate = 1.3;  // Kecepatan bicara
            pesan.pitch = 1.0;  // Nada suara
            pesan.volume = 1.0; // Volume

            pesan.onstart = function() {
                console.log('Suara dimulai:', nomor, nama);
            };

            pesan.onerror = function(event) {
                console.error('Error TTS:', event);
            };

            window.speechSynthesis.speak(pesan);
        }

        // Panggil antrian berikutnya
        async function panggilBerikutnya() {
            const btnPanggil = document.getElementById('btnPanggil');
            btnPanggil.disabled = true;
            btnPanggil.textContent = '⏳ Memanggil...';

            try {
                const response = await fetch('/admin/panggil', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    }
                });

                const result = await response.json();
                
                if (!result.success) {
                    alert(result.message || 'Tidak ada antrian');
                } else {
                    // Refresh data immediately
                    await fetchData();
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Gagal memanggil antrian');
            } finally {
                btnPanggil.disabled = false;
                btnPanggil.textContent = '📢 Panggil Berikutnya';
            }
        }

        // Tandai sebagai terlambat
        async function tandaiTerlambat() {
            if (!confirm('Tandai yang sedang dipanggil sebagai terlambat?')) {
                return;
            }

            try {
                const response = await fetch('/admin/terlambat', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    }
                });

                const result = await response.json();
                
                if (!result.success) {
                    alert(result.message || 'Gagal menandai terlambat');
                } else {
                    await fetchData();
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Gagal menandai terlambat');
            }
        }

        // Panggil ulang yang terlambat
        async function panggilTerlambat(nomor) {
            try {
                const response = await fetch('/admin/panggil-terlambat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ nomor })
                });

                const result = await response.json();
                
                if (!result.success) {
                    alert(result.message || 'Gagal memanggil');
                } else {
                    await fetchData();
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Gagal memanggil antrian');
            }
        }

        // Polling setiap 2 detik
        setInterval(fetchData, 2000);

        // Load pertama kali
        fetchData();
    </script>
</body>
</html>
