# 🔧 Troubleshooting - Papan Lemot/Tidak Bisa Dibuka

## ⚡ Solusi Cepat

### 1. Gunakan Papan Versi Simple (Tanpa SSE)

Buka URL ini sebagai gantinya:
```
http://localhost:8000/papan-simple
```

Versi ini menggunakan **polling** (fetch data setiap 2 detik) bukan SSE, lebih ringan dan lebih stabil.

### 2. Test Cache Berfungsi

Buka:
```
http://localhost:8000/test/cache
```

Harus tampil JSON dengan struktur:
```json
{
  "cache_driver": "file",
  "data": {
    "sedang_dipanggil": null,
    "antrian": [],
    "terlambat": []
  }
}
```

Jika `cache_driver` bukan `file`, cek `.env` pastikan:
```
CACHE_STORE=file
```

### 3. Clear Cache Laravel

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### 4. Restart Server

Stop server (Ctrl+C), lalu jalankan lagi:
```bash
php artisan serve
```

---

## 🐛 Diagnosis Masalah

### Cek Console Browser

1. Buka `/papan` di browser
2. Tekan F12 untuk buka Developer Tools
3. Lihat tab **Console** dan **Network**

**Jika ada error:**

#### Error: `EventSource failed` atau `net::ERR_INCOMPLETE_CHUNKED_ENCODING`
**Penyebab**: SSE stream gagal atau timeout  
**Solusi**: Gunakan `/papan-simple` (versi polling)

#### Error: `Failed to load resource: the server responded with a status of 500`
**Penyebab**: Error di controller atau cache  
**Solusi**: 
```bash
php artisan cache:clear
php artisan config:clear
```
Cek log: `storage/logs/laravel.log`

#### Error: Audio related (tingdong.mp3)
**Penyebab**: File audio tidak ada  
**Solusi**: 
- Versi SSE `/papan` → download audio dulu (lihat `public/sounds/README.md`)
- Versi Simple `/papan-simple` → tidak perlu audio

---

## 🔍 Penyebab Umum "Lemot"

### 1. SSE Connection Blocking
**Gejala**: Halaman loading terus, tidak muncul  
**Penyebab**: Server SSE memakan waktu lama untuk start  
**Solusi**: Gunakan `/papan-simple` (polling mode)

### 2. PHP Max Execution Time
**Gejala**: Halaman timeout setelah 30-60 detik  
**Penyebab**: PHP setting `max_execution_time`  
**Solusi**: Sudah dihandle dengan `set_time_limit(0)` di controller

### 3. Output Buffering
**Gejala**: Data SSE tidak real-time  
**Penyebab**: PHP output buffering aktif  
**Solusi**: Sudah dihandle dengan `ob_end_clean()` di controller

### 4. Browser Cache
**Gejala**: Perubahan kode tidak kelihatan  
**Solusi**: Hard refresh (Ctrl+Shift+R) atau clear browser cache

---

## 📊 Perbandingan Versi

| Feature | `/papan` (SSE) | `/papan-simple` (Polling) |
|---------|----------------|---------------------------|
| Real-time | ✅ Instant | ⏱️ 2 detik delay |
| Performance | 🔴 Berat | ✅ Ringan |
| Suara | ✅ Ada | ❌ Tidak ada |
| Kompleksitas | 🔴 Tinggi | ✅ Simple |
| Rekomendasi | Production | Development/Testing |

---

## 🧪 Test Step-by-Step

### Test 1: Cache
```bash
# Buka browser
http://localhost:8000/test/cache

# Expected output:
{"cache_driver":"file","data":{...}}
```

### Test 2: Papan Simple
```bash
# Buka browser
http://localhost:8000/papan-simple

# Harus langsung muncul (tidak lemot)
```

### Test 3: Guest + Admin
```bash
# Tab 1:
http://localhost:8000/guest
# Isi nama → submit

# Tab 2:
http://localhost:8000/admin
# Lihat antrian muncul
# Klik "Panggil Berikutnya"
```

### Test 4: Papan SSE (opsional)
```bash
# Tab 3:
http://localhost:8000/papan

# Jika lemot → gunakan /papan-simple
```

---

## ✅ Checklist Debugging

- [ ] Server Laravel running (`php artisan serve`)
- [ ] `CACHE_STORE=file` di `.env`
- [ ] Clear cache (`php artisan cache:clear`)
- [ ] Test `/test/cache` → JSON tampil
- [ ] Test `/papan-simple` → Tidak lemot
- [ ] Test `/guest` → Bisa daftar
- [ ] Test `/admin` → Bisa panggil

---

## 🚀 Rekomendasi

**Untuk Development/Testing:**  
→ Gunakan `/papan-simple` (ringan, cepat, reliable)

**Untuk Production:**  
→ Gunakan `/papan` (SSE, real-time)  
→ Tapi pastikan server capable (tidak shared hosting)

**Alternative:**  
→ Bisa modifikasi `/papan-simple` tambahkan suara jika perlu

---

## 💡 Tips Performance

1. **Gunakan Redis** untuk cache (production)
   ```env
   CACHE_STORE=redis
   ```

2. **Tuning SSE interval** di `AntrianController.php`:
   ```php
   sleep(2); // 2 detik update (current)
   sleep(5); // 5 detik lebih hemat
   ```

3. **Gunakan Queue** untuk notifikasi
4. **Load balancer** dengan sticky sessions

---

## 📞 Jika Masih Bermasalah

1. Cek `storage/logs/laravel.log`
2. Screenshot error di Console browser
3. Test dengan browser berbeda (Chrome/Firefox)
4. Pastikan tidak ada firewall/antivirus blocking

---

**Quick Fix**: Gunakan `/papan-simple` untuk bypass masalah SSE!
