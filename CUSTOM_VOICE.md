# 🎤 Menggunakan Voice Spesifik

## ✅ Voice "Microsoft Gadis Online" Sudah Diset

Papan antrian sekarang menggunakan **Microsoft Gadis Online (Natural)** secara default.

---

## 🔧 Yang Sudah Diubah

### 1. Voice Selection
Sistem sekarang akan:
1. **Prioritas 1**: Cari voice dengan nama "Gadis"
2. **Prioritas 2**: Fallback ke voice Indonesia lainnya
3. **Console log**: Tampilkan voice yang digunakan

### 2. Voice Loading
Voice di-load saat halaman pertama kali dibuka, jadi sudah siap saat tombol panggil diklik.

### 3. Indicator Badge
Badge di header akan menampilkan: **🔊 Suara aktif (Microsoft Gadis)**

---

## 🧪 Cara Test

### 1. Refresh Papan
```
http://localhost:8000/papan-simple
```

### 2. Buka Console (F12)
Lihat pesan: `Voice dipilih: Microsoft Gadis Online (Natural) - Indonesian (Indonesia)`

### 3. Klik Aktivasi Suara
- Dengar: "Suara berhasil diaktifkan" (dengan suara Gadis)
- Badge berubah: 🔊 Suara aktif (Microsoft Gadis)

### 4. Test Panggil
- Daftar antrian dari `/guest`
- Klik "Panggil Berikutnya"
- Dengar suara dengan voice Microsoft Gadis

---

## 🎛️ Ganti Voice Lain

Jika mau ganti ke voice lain, edit `papan-simple.blade.php`:

### Lokasi File:
```
resources/views/antrian/papan-simple.blade.php
```

### Cari Fungsi loadVoices():
```javascript
function loadVoices() {
    const voices = window.speechSynthesis.getVoices();
    
    // Ganti nama voice di sini
    selectedVoice = voices.find(voice => 
        voice.name.includes('Gadis')  // ← Ganti ini
    );
    
    // ...
}
```

### Contoh Voice Lain:

#### Microsoft Rizki (Laki-laki):
```javascript
selectedVoice = voices.find(voice => 
    voice.name.includes('Rizki')
);
```

#### Microsoft Andika (Perempuan):
```javascript
selectedVoice = voices.find(voice => 
    voice.name.includes('Andika')
);
```

#### Voice Spesifik by Full Name:
```javascript
selectedVoice = voices.find(voice => 
    voice.name === 'Microsoft Gadis Online (Natural) - Indonesian (Indonesia)'
);
```

#### Multiple Fallback:
```javascript
selectedVoice = voices.find(voice => 
    voice.name.includes('Gadis') || 
    voice.name.includes('Andika') ||
    voice.name.includes('Rizki')
);
```

---

## 🔍 Debug Voice

Jika voice tidak terdengar atau salah, buka Console (F12) dan ketik:

```javascript
// Lihat voice yang dipilih
console.log(selectedVoice);

// Lihat semua voice tersedia
speechSynthesis.getVoices().forEach(v => {
    console.log(v.name, v.lang);
});
```

---

## 📊 Voice Priority Logic

Sistem sekarang menggunakan prioritas:

```
1. Microsoft Gadis Online (Natural)
   ↓ (jika tidak ada)
2. Voice Indonesia lainnya (id-ID)
   ↓ (jika tidak ada)
3. Default browser voice
```

Jadi jika "Microsoft Gadis" tidak tersedia, akan otomatis pakai voice Indonesia lain yang ada.

---

## 💡 Tips

### Voice Natural vs Online
- **Natural**: Kualitas lebih bagus, suara lebih smooth
- **Online**: Versi standar

Jika ada pilihan, selalu pilih yang "Natural".

### Voice Loading
Beberapa browser perlu waktu untuk load voices. Jika suara tidak muncul:
1. Refresh halaman
2. Tunggu 1-2 detik
3. Klik aktivasi suara

---

## ✅ Summary

**Voice saat ini:** Microsoft Gadis Online (Natural)  
**Bahasa:** Indonesia (id-ID)  
**Status:** ✅ Sudah diset default

**Test:**
1. Refresh `/papan-simple`
2. Buka Console → lihat "Voice dipilih: Microsoft Gadis..."
3. Klik aktivasi → dengar suara test
4. Panggil antrian → dengar dengan suara Gadis

**Cara ganti:** Edit `loadVoices()` di `papan-simple.blade.php`
