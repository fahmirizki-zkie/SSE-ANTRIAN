# ⚡ Cara Atur Kecepatan Suara

## 📍 Lokasi File

```
resources/views/antrian/papan-simple.blade.php
```

## 🔍 Cari Fungsi Ini (sekitar baris 480-500)

Gunakan Ctrl+F dan cari: **`pesan.rate`**

Atau cari fungsi: **`function bunyikanSuara`**

## 📝 Kode yang Harus Diubah

```javascript
// Bunyikan suara TTS
function bunyikanSuara(nomor, nama) {
    window.speechSynthesis.cancel();

    const pesan = new SpeechSynthesisUtterance(
        `Nomor antrian ${nomor}. ${nama}, silakan masuk.`
    );
    
    if (selectedVoice) {
        pesan.voice = selectedVoice;
    }
    
    pesan.lang = 'id-ID';
    pesan.rate = 0.85;  // ← UBAH ANGKA INI (kecepatan)
    pesan.pitch = 1.0;  // ← Nada suara (opsional)
    pesan.volume = 1.0; // ← Volume (opsional)

    // ... kode lainnya
}
```

## ⚙️ Nilai Rate (Kecepatan)

| Nilai | Kecepatan | Kapan Digunakan |
|-------|-----------|-----------------|
| **0.5** | Sangat lambat | Lansia, ruang berisik |
| **0.7** | Lambat | Lebih jelas, tidak terburu |
| **0.85** | Agak lambat | **Default saat ini** ✅ |
| **1.0** | Normal | Kecepatan bicara natural |
| **1.2** | Agak cepat | Lebih efisien |
| **1.5** | Cepat | Antrian padat |
| **2.0** | Sangat cepat | Maksimal (tidak disarankan) |

## 🎯 Rekomendasi Berdasarkan Kondisi

### Ruang Kecil / Sepi
```javascript
pesan.rate = 1.0;  // Normal, cepat selesai
```

### Ruang Besar / Berisik
```javascript
pesan.rate = 0.7;  // Lambat, lebih jelas
```

### Antrian Cepat (banyak orang)
```javascript
pesan.rate = 1.2;  // Agak cepat, efisien
```

### Ada Lansia / Kurang Dengar
```javascript
pesan.rate = 0.6;  // Sangat jelas
```

## 🎛️ Setting Lainnya (Opsional)

### Pitch (Nada Suara)
```javascript
pesan.pitch = 1.0;  // Default
pesan.pitch = 0.8;  // Lebih rendah (suara berat)
pesan.pitch = 1.2;  // Lebih tinggi (suara cempreng)
```

### Volume
```javascript
pesan.volume = 1.0;  // Maksimal (default)
pesan.volume = 0.7;  // 70% volume
pesan.volume = 0.5;  // 50% volume
```

## 📝 Contoh Setting Lengkap

### Setting 1: Jelas & Lambat
```javascript
pesan.rate = 0.7;
pesan.pitch = 1.0;
pesan.volume = 1.0;
```

### Setting 2: Cepat & Efisien
```javascript
pesan.rate = 1.2;
pesan.pitch = 1.0;
pesan.volume = 0.9;
```

### Setting 3: Untuk Lansia
```javascript
pesan.rate = 0.6;
pesan.pitch = 0.9;  // Sedikit rendah, lebih jelas
pesan.volume = 1.0;
```

## 🔧 Cara Edit

### 1. Buka File
```
resources/views/antrian/papan-simple.blade.php
```

### 2. Tekan Ctrl+F, cari:
```
pesan.rate
```

### 3. Ubah angkanya:
```javascript
// Dari:
pesan.rate = 0.85;

// Jadi (contoh lebih cepat):
pesan.rate = 1.0;
```

### 4. Save (Ctrl+S)

### 5. Refresh browser:
```
Ctrl+R atau F5
```

### 6. Test:
- Klik aktivasi suara
- Panggil antrian
- Dengar perbedaannya!

## 💡 Tips Memilih Kecepatan

1. **Test beberapa nilai**
   - Mulai dari 0.85 (default)
   - Coba 1.0 (normal)
   - Coba 0.7 (lambat)
   - Pilih yang paling pas

2. **Pertimbangkan**:
   - Ukuran ruangan
   - Tingkat kebisingan
   - Usia rata-rata pengunjung
   - Kecepatan antrian

3. **Jangan terlalu ekstrem**:
   - Jangan < 0.5 (terlalu lambat, membosankan)
   - Jangan > 1.5 (terlalu cepat, tidak jelas)

## 🎤 Test dengan Halaman Khusus

Buka halaman test untuk coba berbagai kecepatan:
```
http://localhost:8000/test-voice.html
```

Di situ bisa test rate, pitch, dan volume secara real-time tanpa edit kode!

## ✅ Summary

**File**: `resources/views/antrian/papan-simple.blade.php`  
**Cari**: `pesan.rate = 0.85;`  
**Ubah**: Ganti angka 0.85 dengan nilai yang Anda inginkan  
**Range**: 0.5 (lambat) - 2.0 (cepat)  
**Rekomendasi**: 0.7 - 1.2

---

**Contoh Cepat:**
```javascript
pesan.rate = 1.0;  // ← Ubah jadi ini untuk kecepatan normal
```

Save → Refresh → Test! 🚀
