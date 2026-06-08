# 🔊 Audio Ting-Tong untuk Papan Antrian

## Cara Mendapatkan File Audio

Anda perlu file audio `tingdong.mp3` untuk suara notifikasi sebelum TTS berbicara.

### Opsi 1: Download dari Internet (Gratis)

**Sumber yang disarankan:**
1. **Freesound.org** - https://freesound.org/
   - Cari: "ding dong", "bell", "notification"
   - Filter: Creative Commons 0 (domain publik)
   - Download dan rename menjadi `tingdong.mp3`

2. **Pixabay** - https://pixabay.com/sound-effects/
   - Cari: "doorbell" atau "ding"
   - Semua file gratis untuk penggunaan komersial
   - Download format MP3

3. **Zapsplat** - https://www.zapsplat.com/
   - Cari: "doorbell chime"
   - Free dengan registrasi

### Opsi 2: Gunakan Online Audio Editor

1. Buka https://www.soundjay.com/doorbell-sound-effect.html
2. Download salah satu doorbell sound
3. (Opsional) Edit dengan https://audiotrimmer.com/ untuk potong durasi
4. Simpan sebagai `tingdong.mp3`

### Opsi 3: Rekam Sendiri

Gunakan smartphone untuk merekam suara bel atau notifikasi, lalu convert ke MP3.

## Rekomendasi Spesifikasi Audio

- **Format**: MP3
- **Durasi**: 1-3 detik (pendek agar tidak ganggu TTS)
- **Bitrate**: 128 kbps (cukup untuk notifikasi)
- **Volume**: Sedang (tidak terlalu keras)

## Cara Meletakkan File

Setelah download, letakkan file dengan nama `tingdong.mp3` di folder ini:

```
public/sounds/tingdong.mp3
```

## Testing

Setelah file diletakkan, buka halaman `/papan` dan klik tombol "Aktifkan Suara" untuk test.

## Alternatif: Tanpa Audio File

Jika tidak ingin menggunakan audio ting-tong, aplikasi akan tetap berfungsi dengan TTS saja. Audio error akan di-catch dan langsung lompat ke TTS.

---

**Catatan**: Pastikan file audio tidak melanggar copyright. Gunakan file dengan lisensi Creative Commons 0 atau domain publik untuk keamanan hukum.
