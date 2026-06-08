# ⚡ Quick Start - Sistem Antrian SSE

## 1️⃣ Download Audio (Opsional)

**Audio hanya untuk `/papan` (versi SSE dengan suara).**  
Jika pakai `/papan-simple`, **tidak perlu** download audio.

### Jika ingin audio (opsional):
1. Buka: https://pixabay.com/sound-effects/search/doorbell/
2. Download file MP3 pertama
3. Rename jadi `tingdong.mp3`
4. Letakkan di: `public/sounds/tingdong.mp3`

---

## 2️⃣ Jalankan Server

```bash
php artisan serve
```

---

## 3️⃣ Test Aplikasi (CUKUP 2 TAB!)

### ✅ Cara Rekomendasi (Papan + Kontrol Jadi Satu):

**Buka 2 tab saja:**

```
Tab 1: http://localhost:8000/guest        → Daftar antrian
Tab 2: http://localhost:8000/papan-simple → Papan + Tombol Panggil
```

**Fitur `/papan-simple`:**
- ✅ Layar antrian (nomor besar di tengah)
- ✅ Suara TTS otomatis (Bahasa Indonesia)
- ✅ Tombol "Panggil Berikutnya" di sidebar
- ✅ List antrian & terlambat
- ✅ Semua kontrol admin ada di sini
- ✅ Auto-refresh setiap 2 detik
- ✅ Tidak lemot, langsung muncul

### Test Flow:
1. **Tab Guest**: Isi nama → Submit (bisa isi 3-5 orang)
2. **Tab Papan-Simple**: 
   - **Klik 1x di mana saja** untuk aktivasi suara (badge berubah hijau 🔊)
   - Lihat antrian muncul di sidebar kanan
   - Klik "📢 Panggil Berikutnya"
   - **Dengar suara**: "Nomor antrian X, [Nama], silakan masuk"
   - Nomor besar muncul di layar kiri
   - Klik "⏰ Tandai Terlambat" jika perlu
   - Bisa panggil ulang dari list terlambat (juga ada suara)

---

## 🎯 Alternatif Lain (3 Tab - Tidak Disarankan)

Jika mau pisah admin & papan (tapi lemot):

```
Tab 1: http://localhost:8000/guest  → Daftar
Tab 2: http://localhost:8000/admin  → Admin dashboard
Tab 3: http://localhost:8000/papan  → Layar (SSE + suara)
```

⚠️ **Warning**: Tab ke-3 mungkin loading lama karena SSE

---

## 🆘 Troubleshooting

**Papan lemot/tidak bisa dibuka?**  
→ Gunakan `/papan-simple` (sudah ada tombol panggil)

**Suara tidak berbunyi?**  
→ Klik 1x di halaman untuk aktivasi (badge harus hijau 🔊)  
→ Baca `FITUR_SUARA.md` untuk detail

**Test cache berfungsi:**
```
http://localhost:8000/test/cache
```

**Detail lengkap:** Baca `TROUBLESHOOTING.md`

---

## ✅ Checklist

- [x] `CACHE_STORE=file` di `.env` ✅ (sudah diset)
- [ ] Server Laravel running (`php artisan serve`)
- [ ] Buka 2 tab: `/guest` dan `/papan-simple`
- [ ] Test daftar → panggil → lihat update

---

**REKOMENDASI: Pakai `/papan-simple` saja, semua fitur sudah ada di situ!**
