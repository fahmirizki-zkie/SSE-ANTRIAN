<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Antrian #{{ $nomor }}</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            color: #e2e8f0;
            padding: 1rem;
        }

        .ticket-container {
            background: rgba(30, 41, 59, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 3rem 2rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            text-align: center;
            max-width: 500px;
            width: 100%;
            border: 1px solid rgba(148, 163, 184, 0.1);
            position: relative;
            overflow: hidden;
        }

        .ticket-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(71, 85, 105, 0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .ticket-content {
            position: relative;
            z-index: 1;
        }

        .icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        h1 {
            font-size: 1.2rem;
            font-weight: 500;
            margin-bottom: 1rem;
            color: #94a3b8;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .nomor-antrian {
            font-size: 6rem;
            font-weight: 700;
            color: #f1f5f9;
            margin: 1rem 0;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            line-height: 1;
        }

        .nama {
            font-size: 1.8rem;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px dashed rgba(148, 163, 184, 0.2);
        }

        .info {
            background: rgba(15, 23, 42, 0.5);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(148, 163, 184, 0.1);
        }

        .info p {
            color: #94a3b8;
            line-height: 1.8;
            font-size: 0.95rem;
        }

        .status {
            display: inline-block;
            padding: 0.5rem 1.5rem;
            background: linear-gradient(135deg, #475569 0%, #334155 100%);
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #f1f5f9;
        }

        .footer {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px dashed rgba(148, 163, 184, 0.2);
            color: #64748b;
            font-size: 0.85rem;
        }

        @media print {
            body {
                background: white;
            }
            .ticket-container {
                box-shadow: none;
                border: 2px solid #333;
            }
        }
    </style>
</head>
<body>
    <div class="ticket-container">
        <div class="ticket-content">
            <div class="icon">🎫</div>
            
            <h1>Nomor Antrian Anda</h1>
            
            <div class="nomor-antrian">{{ $nomor }}</div>
            
            <div class="nama">{{ $nama }}</div>
            
            <div class="info">
                <p>Mohon menunggu hingga nomor Anda dipanggil.</p>
                <p>Harap berada di ruang tunggu saat giliran Anda tiba.</p>
            </div>
            
            <div class="status">⏳ Menunggu</div>
            
            <div class="footer">
                Simpan halaman ini atau screenshot sebagai bukti<br>
                Waktu: {{ date('d/m/Y H:i') }}
            </div>
        </div>
    </div>
</body>
</html>
