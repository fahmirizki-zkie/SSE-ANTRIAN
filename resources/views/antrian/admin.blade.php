<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - Kelola Antrian</title>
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
            padding: 2rem;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        header {
            text-align: center;
            margin-bottom: 2rem;
        }

        h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #f1f5f9;
            margin-bottom: 0.5rem;
        }

        .subtitle {
            color: #94a3b8;
            font-size: 1rem;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .card {
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 2rem;
            border: 1px solid rgba(148, 163, 184, 0.1);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        .card h2 {
            font-size: 1.1rem;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sedang-dipanggil {
            grid-column: 1 / -1;
            background: rgba(51, 65, 85, 0.9);
            text-align: center;
            padding: 3rem 2rem;
        }

        .sedang-dipanggil .nomor {
            font-size: 5rem;
            font-weight: 700;
            color: #f1f5f9;
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .sedang-dipanggil .nama {
            font-size: 2rem;
            color: #cbd5e1;
            margin-bottom: 2rem;
        }

        .sedang-dipanggil .kosong {
            font-size: 1.5rem;
            color: #64748b;
            padding: 2rem;
        }

        .btn {
            padding: 0.875rem 1.75rem;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 0.25rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #475569 0%, #334155 100%);
            color: #f1f5f9;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #334155 0%, #1e293b 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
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
        }

        .list-item {
            background: rgba(15, 23, 42, 0.5);
            padding: 1rem 1.25rem;
            margin-bottom: 0.75rem;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(148, 163, 184, 0.1);
            transition: all 0.3s ease;
        }

        .list-item:hover {
            background: rgba(15, 23, 42, 0.7);
            transform: translateX(5px);
        }

        .list-item .nomor {
            font-size: 1.5rem;
            font-weight: 700;
            color: #f1f5f9;
            min-width: 60px;
        }

        .list-item .nama {
            flex: 1;
            color: #cbd5e1;
            font-size: 1.1rem;
        }

        .list-item .btn-small {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        .empty {
            text-align: center;
            padding: 2rem;
            color: #64748b;
            font-style: italic;
        }

        .badge {
            display: inline-block;
            padding: 0.375rem 0.875rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .badge-info {
            background: rgba(71, 85, 105, 0.3);
            color: #cbd5e1;
        }

        @media (max-width: 768px) {
            .grid {
                grid-template-columns: 1fr;
            }
            
            .sedang-dipanggil .nomor {
                font-size: 3.5rem;
            }
            
            .sedang-dipanggil .nama {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>👨‍💼 Admin Dashboard</h1>
            <p class="subtitle">Kelola Antrian Real-Time</p>
        </header>

        <div class="grid">
            <!-- Sedang Dipanggil -->
            <div class="card sedang-dipanggil">
                <h2>🔔 Sedang Dipanggil</h2>
                <div id="sedangDipanggil">
                    <div class="kosong">Belum ada yang dipanggil</div>
                </div>
                <div style="margin-top: 2rem;">
                    <button class="btn btn-primary" id="btnPanggil" onclick="panggilBerikutnya()">
                        📢 Panggil Berikutnya
                    </button>
                    <button class="btn btn-danger" id="btnTerlambat" onclick="tandaiTerlambat()" style="display:none;">
                        ⏰ Tandai Terlambat
                    </button>
                </div>
            </div>

            <!-- Daftar Antrian -->
            <div class="card">
                <h2>📋 Daftar Antrian <span class="badge badge-info" id="badgeAntrian">0</span></h2>
                <ul class="list" id="listAntrian">
                    <li class="empty">Tidak ada antrian</li>
                </ul>
            </div>

            <!-- Daftar Terlambat -->
            <div class="card">
                <h2>⏱️ Terlambat <span class="badge badge-info" id="badgeTerlambat">0</span></h2>
                <ul class="list" id="listTerlambat">
                    <li class="empty">Tidak ada yang terlambat</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        let eventSource;
        let reconnectAttempts = 0;
        const maxReconnectAttempts = 5;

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
                        updateUI(data);
                        reconnectAttempts = 0;
                    } catch (e) {
                        console.error('Error parsing SSE data:', e);
                    }
                });

                eventSource.addEventListener('open', function() {
                    console.log('SSE connected');
                    reconnectAttempts = 0;
                });

                eventSource.onerror = function() {
                    console.log('SSE reconnecting...');
                    
                    if (reconnectAttempts < maxReconnectAttempts) {
                        reconnectAttempts++;
                        setTimeout(() => {
                            initSSE();
                        }, 2000 * reconnectAttempts);
                    }
                };
            } catch (e) {
                console.error('Error initializing SSE:', e);
            }
        }

        // Update UI berdasarkan data SSE
        function updateUI(data) {
            // Update sedang dipanggil
            const sedangDipanggilDiv = document.getElementById('sedangDipanggil');
            const btnTerlambat = document.getElementById('btnTerlambat');
            
            if (data.sedang_dipanggil) {
                sedangDipanggilDiv.innerHTML = `
                    <div class="nomor">${data.sedang_dipanggil.nomor}</div>
                    <div class="nama">${data.sedang_dipanggil.nama}</div>
                `;
                btnTerlambat.style.display = 'inline-block';
            } else {
                sedangDipanggilDiv.innerHTML = '<div class="kosong">Belum ada yang dipanggil</div>';
                btnTerlambat.style.display = 'none';
            }

            // Update daftar antrian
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
                listAntrian.innerHTML = '<li class="empty">Tidak ada antrian</li>';
                badgeAntrian.textContent = '0';
            }

            // Update daftar terlambat
            const listTerlambat = document.getElementById('listTerlambat');
            const badgeTerlambat = document.getElementById('badgeTerlambat');
            
            if (data.terlambat && data.terlambat.length > 0) {
                listTerlambat.innerHTML = data.terlambat.map(item => `
                    <li class="list-item">
                        <span class="nomor">${item.nomor}</span>
                        <span class="nama">${item.nama}</span>
                        <button class="btn btn-primary btn-small" onclick="panggilTerlambat(${item.nomor})">
                            📢 Panggil
                        </button>
                    </li>
                `).join('');
                badgeTerlambat.textContent = data.terlambat.length;
            } else {
                listTerlambat.innerHTML = '<li class="empty">Tidak ada yang terlambat</li>';
                badgeTerlambat.textContent = '0';
            }
        }

        // Panggil antrian berikutnya
        async function panggilBerikutnya() {
            const btnPanggil = document.getElementById('btnPanggil');
            btnPanggil.disabled = true;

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
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Gagal memanggil antrian');
            } finally {
                btnPanggil.disabled = false;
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
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Gagal memanggil antrian');
            }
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
        });
    </script>
</body>
</html>
