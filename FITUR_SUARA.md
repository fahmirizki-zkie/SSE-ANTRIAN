# 🔊 Fitur Suara di Papan Antrian

## 🎤 Teknologi yang Digunakan

Aplikasi ini menggunakan **Web Speech API** - teknologi bawaan browser modern.

### Karakteristik:
- ✅ **Tidak perlu library tambahan** (tidak pakai Google TTS API, Amazon Polly, dll)
- ✅ **Tidak perlu file audio MP3** untuk suara orang bicara
- ✅ **Gratis** - menggunakan voice engine dari Windows
- ✅ **Offline** - tidak perlu koneksi internet
- ✅ **Real-time** - langsung convert teks ke suara

### Voice Engine:
Browser menggunakan **Text-to-Speech (TTS) engine** yang sudah ter-install di sistem operasi Anda:

**Windows 10/11:**
- Microsoft Andika (Indonesia - Perempuan)
- Microsoft Rizki (Indonesia - Laki-laki) - jika ter-install

**Voice engine ini sudah built-in di Windows**, jadi tidak perlu install apapun.

---

## 🧪 Cek Voice yang Tersedia

Buka halaman test ini untuk melihat semua voice di sistem Anda:

```
http://localhost:8000/test-voice.html
```

Di halaman ini Anda bisa:
- ✅ Lihat semua voice yang tersedia
- ✅ Test setiap voice
- ✅ Coba baca teks custom
- ✅ Lihat voice mana yang bahasa Indonesia

---

## ✅ Suara Sudah Ditambahkan ke `/papan-simple`

Sekarang papan simple memiliki **Text-to-Speech (TTS)** otomatis!

---

## 🎵 Cara Kerja Suara

### 1. Aktivasi Suara

**Browser memerlukan user gesture (klik) untuk memutar suara.**

Saat pertama buka `/papan-simple`:
- Anda akan melihat badge merah: **🔇 Klik di mana saja untuk aktifkan suara**
- Klik 1x di mana saja di halaman
- Badge berubah hijau: **🔊 Suara aktif**
- Suara test: "Suara berhasil diaktifkan" akan berbunyi

### 2. Suara Otomatis Saat Panggil

Setiap kali Anda klik **"📢 Panggil Berikutnya"**:

1. Nomor dan nama muncul di layar
2. **Suara TTS otomatis berbunyi:**
   ```
   "Nomor antrian [nomor]. [Nama], silakan masuk."
   ```

**Contoh:**
- Nomor 5, Budi → Suara: "Nomor antrian 5. Budi, silakan masuk."
- Nomor 10, Siti → Suara: "Nomor antrian 10. Siti, silakan masuk."

### 3. Suara Saat Panggil Ulang Terlambat

Klik tombol 📢 di list terlambat:
- Suara akan berbunyi dengan nomor dan nama yang dipanggil

---

## ⚙️ Spesifikasi TTS

| Setting | Value | Keterangan |
|---------|-------|------------|
| Bahasa | `id-ID` | Bahasa Indonesia |
| Rate | 0.85 | Kecepatan bicara (agak lambat, jelas) |
| Pitch | 1.0 | Nada suara (normal) |
| Volume | 1.0 | Volume penuh |

---

## 🧪 Test Suara

### Test 1: Aktivasi
1. Buka `/papan-simple`
2. Klik di mana saja di halaman
3. **Dengar**: "Suara berhasil diaktifkan"
4. Badge berubah hijau ✅

### Test 2: Panggil Antrian
1. Pastikan ada antrian (daftar dari `/guest`)
2. Klik "📢 Panggil Berikutnya"
3. **Dengar**: "Nomor antrian [X]. [Nama], silakan masuk."
4. Layar menampilkan nomor besar ✅

### Test 3: Multiple Calls
1. Klik "Panggil Berikutnya" beberapa kali
2. Setiap panggilan baru = suara baru
3. Suara lama di-cancel otomatis

---

## 🔇 Troubleshooting Suara

### Suara tidak berbunyi?

#### 1. Belum Klik untuk Aktivasi
**Gejala**: Badge masih merah 🔇  
**Solusi**: Klik 1x di mana saja di halaman

#### 2. Volume System Mute
**Gejala**: Badge hijau tapi tidak dengar suara  
**Solusi**: Cek volume speaker/headphone

#### 3. Browser Tidak Support TTS
**Gejala**: Console error "speechSynthesis not supported"  
**Solusi**: 
- Gunakan browser Chrome/Edge (paling bagus untuk TTS Indonesia)
- Update browser ke versi terbaru

#### 4. TTS Bahasa Indonesia Tidak Ada
**Gejala**: Suara berbunyi tapi bahasa Inggris atau aneh  
**Solusi**:
- **Windows**: Install bahasa Indonesia di Windows Settings
  - Settings → Time & Language → Language
  - Add Indonesian language pack
  - Restart browser
- **Chrome**: Otomatis menggunakan voice dari OS

#### 5. Suara Terlalu Cepat/Lambat
**Gejala**: Suara terburu-buru atau terlalu pelan  
**Solusi**: Edit `papan-simple.blade.php`:
```javascript
pesan.rate = 0.85;  // Ubah nilai ini
// 0.5 = sangat lambat
// 1.0 = normal
// 1.5 = cepat
```

---

## 🎛️ Customisasi Suara

Edit file: `resources/views/antrian/papan-simple.blade.php`

### Ubah Teks Yang Dibacakan

Cari fungsi `bunyikanSuara()`:
```javascript
const pesan = new SpeechSynthesisUtterance(
    `Nomor antrian ${nomor}. ${nama}, silakan masuk.`
);
```

**Contoh custom:**
```javascript
// Lebih formal
`Nomor urut ${nomor}. Atas nama ${nama}. Silakan menuju loket.`

// Lebih santai
`Nomor ${nomor}. ${nama}. Ayo masuk.`

// Dengan informasi loket
`Nomor antrian ${nomor}. ${nama}. Silakan ke loket 1.`
```

### Ubah Kecepatan/Nada

```javascript
pesan.rate = 0.85;   // 0.5-2.0 (lambat-cepat)
pesan.pitch = 1.0;   // 0-2 (rendah-tinggi)
pesan.volume = 1.0;  // 0-1 (pelan-keras)
```

---

## 🔊 Tips Penggunaan

### Untuk Ruang Kecil
- Volume 0.8-1.0 cukup
- Rate 0.85 (standar)

### Untuk Ruang Besar/Berisik
- Volume 1.0 (maksimal)
- Rate 0.7 (lebih lambat, lebih jelas)
- Sambungkan ke speaker eksternal

### Jika Ada Lansia/Kurang Dengar
- Rate 0.6-0.7 (lebih lambat)
- Volume 1.0
- Ulangi 2x (custom code)

---

## 📊 Perbandingan dengan Papan Lain

| Fitur | `/papan-simple` | `/papan` (SSE) |
|-------|-----------------|----------------|
| Suara TTS | ✅ Ya | ✅ Ya |
| Audio Ting-tong | ❌ Tidak | ✅ Ya (perlu file MP3) |
| Loading | ✅ Cepat | ❌ Lemot |
| Tombol Kontrol | ✅ Ada | ❌ Tidak ada |

---

## 💡 Jika Ingin Audio Ting-Tong

Jika mau suara "ting-tong" dulu baru TTS (seperti `/papan` original):

1. Download file MP3 ting-tong (lihat `public/sounds/README.md`)
2. Edit `papan-simple.blade.php`, tambahkan:

```html
<!-- Sebelum closing </body>, tambah: -->
<audio id="audioTingdong" preload="none">
    <source src="/sounds/tingdong.mp3" type="audio/mpeg">
</audio>
```

3. Ubah fungsi `bunyikanSuara()`:
```javascript
function bunyikanSuara(nomor, nama) {
    const audio = document.getElementById('audioTingdong');
    
    // Main ting-tong dulu
    audio.currentTime = 0;
    audio.play().catch(() => {
        // Jika audio gagal, langsung TTS
        bacaTTS(nomor, nama);
    });
    
    // Setelah ting-tong selesai, baru TTS
    audio.onended = function() {
        bacaTTS(nomor, nama);
    };
}

function bacaTTS(nomor, nama) {
    window.speechSynthesis.cancel();
    const pesan = new SpeechSynthesisUtterance(
        `Nomor antrian ${nomor}. ${nama}, silakan masuk.`
    );
    pesan.lang = 'id-ID';
    pesan.rate = 0.85;
    pesan.pitch = 1.0;
    pesan.volume = 1.0;
    window.speechSynthesis.speak(pesan);
}
```

---

## 🎯 Summary

**Fitur Suara di `/papan-simple`:**
- ✅ TTS Bahasa Indonesia otomatis
- ✅ Aktivasi dengan 1x klik
- ✅ Berbunyi setiap panggil baru
- ✅ Tidak perlu file audio eksternal
- ✅ Mudah di-customize

**Cara Pakai:**
1. Buka `/papan-simple`
2. Klik 1x untuk aktivasi
3. Klik "Panggil Berikutnya"
4. Dengar suara! 🔊
