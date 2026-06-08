# 🚀 Cara Pakai Sistem Antrian (Simple!)

## ✅ SOLUSI: Cukup 2 Tab Browser!

Anda tidak perlu buka 3 tab lagi. Sekarang **papan dan kontrol sudah jadi satu**!

---

## 📺 Screenshot Layout `/papan-simple`

```
┌─────────────────────────────────────────────────────────────────┐
│                 📺 Papan Antrian + Kontrol                      │
│                 Layar Antrian dengan Tombol Panggil             │
├────────────────────────────────┬────────────────────────────────┤
│                                │  🎛️ Kontrol                    │
│         [LAYAR UTAMA]          │  [📢 Panggil Berikutnya]      │
│                                │  [⏰ Tandai Terlambat]         │
│      Nomor Antrian             │                                │
│                                │  📋 Antrian (3)                │
│           [5]                  │  ┌──────────────────┐          │
│                                │  │ 6  Budi          │          │
│         Siti                   │  │ 7  Ani           │          │
│                                │  │ 8  Joni          │          │
│                                │  └──────────────────┘          │
│   Sisa: 3    Terlambat: 1     │                                │
│                                │  ⏱️ Terlambat (1)             │
│                                │  ┌──────────────────┐          │
│                                │  │ 3  Doni   [📢]  │          │
│                                │  └──────────────────┘          │
└────────────────────────────────┴────────────────────────────────┘
```

**Kiri**: Layar besar untuk ditampilkan ke penonton  
**Kanan**: Kontrol admin (tombol panggil, list antrian, dll)

---

## 🎯 Workflow Lengkap (2 Tab)

### Tab 1: Guest (`/guest`)
**Untuk pengunjung yang mau daftar antrian**

1. Buka: `http://localhost:8000/guest`
2. Isi nama
3. Klik "Ambil Nomor Antrian"
4. Tab baru muncul dengan tiket (bisa di-screenshot atau print)

### Tab 2: Papan Simple (`/papan-simple`)
**Untuk operator + layar display**

1. Buka: `http://localhost:8000/papan-simple`
2. **Saat ada antrian baru**, akan muncul di sidebar kanan
3. **Klik "📢 Panggil Berikutnya"**
4. Nomor dan nama muncul **besar di layar kiri**
5. Jika guest tidak datang, klik **"⏰ Tandai Terlambat"**
6. Guest pindah ke list "Terlambat"
7. Bisa panggil ulang dengan klik tombol 📢 di list terlambat

---

## 🎬 Contoh Skenario

### Skenario: Antrian 5 Orang

**Step 1: Daftar (Tab Guest)**
```
Guest 1: "Budi"    → Dapat nomor 1
Guest 2: "Siti"    → Dapat nomor 2
Guest 3: "Andi"    → Dapat nomor 3
Guest 4: "Joni"    → Dapat nomor 4
Guest 5: "Lina"    → Dapat nomor 5
```

**Step 2: Operator (Tab Papan-Simple)**
```
Sidebar menampilkan:
📋 Antrian (5)
  1  Budi
  2  Siti
  3  Andi
  4  Joni
  5  Lina

Klik: [📢 Panggil Berikutnya]

→ Layar utama tampil:
   Nomor: 1
   Nama: Budi
   
→ Sidebar update:
📋 Antrian (4)
  2  Siti
  3  Andi
  4  Joni
  5  Lina
```

**Step 3: Budi Datang**
```
Budi selesai dilayani.
Klik lagi: [📢 Panggil Berikutnya]

→ Layar update jadi: Nomor 2 - Siti
```

**Step 4: Siti Tidak Datang**
```
Siti dipanggil tapi tidak datang.
Klik: [⏰ Tandai Terlambat]

→ Siti pindah ke list terlambat:
⏱️ Terlambat (1)
  2  Siti  [📢]
  
→ Klik [📢 Panggil Berikutnya] lagi
→ Andi (nomor 3) dipanggil
```

**Step 5: Panggil Ulang yang Terlambat**
```
Setelah semua selesai, panggil ulang Siti:
Klik tombol [📢] di sebelah nama "Siti" di list terlambat

→ Siti muncul lagi di layar utama
```

---

## ⚡ Keunggulan `/papan-simple`

| Fitur | Status |
|-------|--------|
| Cepat loading | ✅ Langsung muncul |
| Tidak perlu SSE | ✅ Pakai polling (lebih stabil) |
| Tombol kontrol | ✅ Semua ada di satu halaman |
| List antrian | ✅ Terlihat di sidebar |
| Kelola terlambat | ✅ Ada tombol dan list |
| Auto-update | ✅ Refresh tiap 2 detik |
| Responsive | ✅ Mobile friendly |

---

## 🔄 Update Otomatis

Papan simple akan **otomatis refresh** data setiap **2 detik**.

Jadi jika ada:
- Antrian baru dari guest → langsung muncul di sidebar
- Panggil berikutnya → layar langsung update
- Tandai terlambat → list langsung berubah

**Tidak perlu refresh manual!**

---

## 💡 Tips Penggunaan

### Untuk Ruang Tunggu Kecil (1 PC)
Cukup buka `/papan-simple` fullscreen:
- Kiri: penonton lihat layar
- Kanan: operator klik tombol

### Untuk Ruang Tunggu Besar (2 PC)
PC 1: Buka `/papan-simple` → Zoom 150-200% → Fullscreen (F11)  
PC 2: Buka `/guest` untuk pendaftaran

### Mobile/Tablet
Papan simple responsive, bisa dibuka di tablet:
- Layar akan jadi 1 kolom (atas-bawah)
- Tetap bisa akses semua fitur

---

## 🎨 Customisasi (Opsional)

Jika mau ubah ukuran nomor atau warna, edit file:
```
resources/views/antrian/papan-simple.blade.php
```

Cari bagian:
```css
.nomor-display {
    font-size: 7rem;  /* ← ubah ini untuk ganti ukuran */
}
```

---

## 🆘 Troubleshooting

**Antrian tidak muncul?**  
→ Cek: `http://localhost:8000/test/cache`  
→ Harus tampil JSON dengan data antrian

**Tombol tidak berfungsi?**  
→ Cek Console browser (F12)  
→ Lihat ada error atau tidak

**Loading lama?**  
→ `/papan-simple` seharusnya langsung muncul  
→ Jika tetap lama, restart server

---

## 📞 Summary

**2 Tab Aja Cukup:**
1. `/guest` → Daftar antrian
2. `/papan-simple` → Papan + kontrol (all-in-one)

**Simple, cepat, dan tidak lemot!** 🚀
