# 📡 Sistem Antrian Real-Time dengan SSE

Aplikasi antrian digital menggunakan **Server-Sent Events (SSE)** untuk sinkronisasi real-time tanpa refresh halaman.

## 🚀 Cara Menjalankan

### 1. Setup Environment

Pastikan `CACHE_STORE` di file `.env` sudah diset ke `file`:

```env
CACHE_STORE=file
```

### 2. Download Audio Ting-Tong

Baca instruksi di `public/sounds/README.md` untuk mendapatkan file `tingdong.mp3`.

**Quick Download:**
- https://freesound.org/ (cari "ding dong")
- https://pixabay.com/sound-effects/ (cari "doorbell")

Letakkan file di: `public/sounds/tingdong.mp3`

### 3. Jalankan Server

```bash
php artisan serve
```

### 4. Buka 3 Tab Browser

Test dengan membuka 3 halaman berbeda:

```
Tab 1: http://localhost:8000/guest      → Input nama & ambil nomor
Tab 2: http://localhost:8000/admin      → Dashboard admin
Tab 3: http://localhost:8000/papan      → Layar antrian publik
```

## 📋 Fitur Utama

### Guest (`/guest`)
- Input nama untuk mendaftar antrian
- Otomatis buka tab baru dengan nomor antrian
- Nomor antrian ditampilkan dengan desain tiket

### Admin (`/admin`)
- Lihat daftar antrian real-time (update otomatis via SSE)
- Tombol "Panggil Berikutnya" untuk memanggil antrian
- Tombol "Tandai Terlambat" jika guest tidak hadir
- Bisa panggil ulang yang terlambat dari list terpisah

### Papan Antrian (`/papan`)
- Layar publik untuk ruang tunggu
- Update real-time tanpa refresh
- **Suara otomatis:**
  1. Audio ting-tong (file MP3)
  2. Text-to-Speech: "Nomor antrian X, [Nama], silakan masuk"
- Tampilkan jumlah sisa antrian dan terlambat

## 🎨 Desain

- **Modern Minimalist**: UI bersih dan mudah dibaca
- **Dark Theme**: Warna gelap/muted yang nyaman di mata
- **Gradient Background**: Slate/gray dengan efek blur
- **Responsive**: Mobile-friendly

## 🔧 Teknologi

- **Backend**: Laravel (Cache-based state management)
- **Real-time**: Server-Sent Events (SSE)
- **Suara**: Web Speech API (TTS) + HTML5 Audio
- **Styling**: Pure CSS (no framework)

## ⚠️ Catatan Penting

### SSE Requirements
- SSE memerlukan koneksi HTTP keep-alive
- Jika menggunakan Nginx, pastikan header `X-Accel-Buffering: no` sudah ada (sudah diset di controller)
- Browser modern otomatis reconnect jika koneksi terputus

### Suara di Papan Antrian
- **User gesture required**: Browser memerlukan user klik dulu sebelum bisa memutar audio
- Halaman `/papan` akan menampilkan tombol "Aktifkan Suara" saat pertama kali dibuka
- TTS (Text-to-Speech) menggunakan Web Speech API bawaan browser
- Dukungan bahasa Indonesia: `id-ID`

### Cache Management
- State disimpan di Laravel Cache (driver: file)
- Data akan hilang jika server restart
- Untuk production, gunakan Redis atau database persistent

## 🧪 Cara Testing

### Test Flow Lengkap:

1. **Tab 1 (Guest)**:
   - Isi nama: "Budi"
   - Submit → Tab baru muncul dengan "Nomor 1"

2. **Tab 2 (Admin)**:
   - Lihat "Budi - Nomor 1" muncul di daftar antrian
   - Klik "Panggil Berikutnya"

3. **Tab 3 (Papan)**:
   - Klik "Aktifkan Suara" (sekali saja)
   - Nomor 1 + nama Budi muncul
   - Audio ting-tong berbunyi
   - Suara TTS: "Nomor antrian 1. Budi, silakan masuk"

4. **Test Terlambat**:
   - Di Tab 2, klik "Tandai Terlambat"
   - Lihat Budi pindah ke list "Terlambat"
   - Klik tombol "Panggil" di list terlambat
   - Tab 3 akan update lagi dengan suara

### Test Multiple Queue:

1. Daftar 5 orang dari `/guest`
2. Buka `/admin` dan `/papan` di tab terpisah
3. Klik "Panggil Berikutnya" berulang kali
4. Perhatikan semua tab update real-time

## 🐛 Troubleshooting

| Problem | Solution |
|---------|----------|
| SSE tidak connect | Cek route `/sse/antrian` exist, lihat Console browser |
| Data tidak update real-time | Pastikan `CACHE_STORE=file` di `.env` |
| Suara tidak bunyi | Klik tombol "Aktifkan Suara" di papan dulu |
| Audio ting-tong tidak play | Cek file `public/sounds/tingdong.mp3` exist |
| TTS tidak berbahasa Indonesia | Cek `pesan.lang = 'id-ID'` di papan.blade.php |
| PHP timeout error | Sudah dihandle dengan `set_time_limit(0)` |
| CSRF token mismatch | Clear browser cache dan refresh |

## 📁 Struktur File

```
app/Http/Controllers/
  └── AntrianController.php          → Logic SSE & CRUD antrian

resources/views/antrian/
  ├── guest.blade.php                → Form input nama
  ├── tiket.blade.php                → Tampilan tiket (tab baru)
  ├── admin.blade.php                → Dashboard admin
  └── papan.blade.php                → Layar antrian publik

public/sounds/
  ├── README.md                       → Instruksi download audio
  └── tingdong.mp3                    → File audio (download manual)

routes/
  └── web.php                         → Route definitions
```

## 🔐 Security Notes

- CSRF token sudah diimplementasi di semua POST request
- SSE endpoint (`/sse/antrian`) bersifat read-only
- Untuk production: tambahkan authentication di route admin

## 🚀 Production Checklist

- [ ] Ganti `CACHE_STORE` ke `redis` atau database
- [ ] Tambah authentication/middleware untuk `/admin`
- [ ] Setup queue worker untuk notifikasi tambahan
- [ ] Monitor koneksi SSE (bisa ratusan concurrent connections)
- [ ] Optimize audio file size (compress MP3)
- [ ] Setup proper logging untuk debugging
- [ ] Consider WebSocket untuk traffic sangat tinggi

---

**Dibuat berdasarkan**: DESIGN-SSE-ANTRIAN.md  
**Framework**: Laravel 11  
**Status**: ✅ Ready to Use
