<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Antrian</title>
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
        }

        .container {
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            width: 100%;
            max-width: 450px;
            border: 1px solid rgba(148, 163, 184, 0.1);
        }

        h1 {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #f1f5f9;
            text-align: center;
        }

        .subtitle {
            text-align: center;
            color: #94a3b8;
            margin-bottom: 2rem;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #cbd5e1;
            font-size: 0.9rem;
            font-weight: 500;
        }

        input[type="text"] {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 10px;
            background: rgba(15, 23, 42, 0.5);
            color: #f1f5f9;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #475569;
            background: rgba(15, 23, 42, 0.7);
            box-shadow: 0 0 0 3px rgba(71, 85, 105, 0.2);
        }

        input[type="text"]::placeholder {
            color: #64748b;
        }

        .btn {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #475569 0%, #334155 100%);
            color: #f1f5f9;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .btn:hover {
            background: linear-gradient(135deg, #334155 0%, #1e293b 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .message {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            text-align: center;
            font-size: 0.9rem;
        }

        .message.success {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #86efac;
        }

        .message.error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎫 Ambil Nomor Antrian</h1>
        <p class="subtitle">Silakan masukkan nama Anda</p>

        <div id="message"></div>

        <form id="formDaftar">
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" placeholder="Masukkan nama Anda" required autofocus>
            </div>

            <button type="submit" class="btn" id="btnSubmit">Ambil Nomor Antrian</button>
        </form>
    </div>

    <script>
        const form = document.getElementById('formDaftar');
        const btnSubmit = document.getElementById('btnSubmit');
        const messageDiv = document.getElementById('message');
        const namaInput = document.getElementById('nama');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const nama = namaInput.value.trim();
            if (!nama) {
                showMessage('Nama tidak boleh kosong', 'error');
                return;
            }

            btnSubmit.disabled = true;
            btnSubmit.textContent = 'Memproses...';

            try {
                const response = await fetch('/guest/daftar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ nama })
                });

                const data = await response.json();

                if (data.success) {
                    showMessage('Nomor antrian berhasil dibuat!', 'success');
                    
                    // Buka tab baru dengan tiket
                    setTimeout(() => {
                        window.open(`/guest/tiket/${data.nomor}`, '_blank');
                        namaInput.value = '';
                        messageDiv.innerHTML = '';
                    }, 500);
                } else {
                    showMessage(data.message || 'Terjadi kesalahan', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('Gagal terhubung ke server', 'error');
            } finally {
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'Ambil Nomor Antrian';
            }
        });

        function showMessage(text, type) {
            messageDiv.innerHTML = `<div class="message ${type}">${text}</div>`;
        }
    </script>
</body>
</html>
