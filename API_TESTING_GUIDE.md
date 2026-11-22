# 🧪 PANDUAN TESTING API - LARAVEL SANCTUM

## 📡 Base URL
```
http://192.168.100.23:8000/api
```

---

## 1️⃣ REGISTER - Daftar Akun Baru

**Endpoint:** `POST /api/register`

**Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Body (JSON):**
```json
{
  "name": "Risman Dedy",
  "email": "risman@example.com",
  "no_hp": "081234567890",
  "foto": "",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Response Success (201):**
```json
{
  "success": true,
  "message": "Registrasi akun berhasil.",
  "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
  "user": {
    "id": 1,
    "name": "Risman Dedy",
    "email": "risman@example.com",
    "no_hp": "081234567890",
    "foto": null,
    "created_at": "2026-11-22T10:00:00.000000Z",
    "updated_at": "2026-11-22T10:00:00.000000Z"
  }
}
```

**Response Error (422):**
```json
{
  "message": "Email ini sudah terdaftar, silakan gunakan email lain.",
  "errors": {
    "email": [
      "Email ini sudah terdaftar, silakan gunakan email lain."
    ]
  }
}
```

---

## 2️⃣ LOGIN - Masuk & Dapat Token

**Endpoint:** `POST /api/login`

**Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Body (JSON):**
```json
{
  "email": "risman@example.com",
  "password": "password123"
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Login berhasil.",
  "token": "2|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
  "user": {
    "id": 1,
    "name": "Risman Dedy",
    "email": "risman@example.com",
    "no_hp": "081234567890",
    "foto": null,
    "created_at": "2026-11-22T10:00:00.000000Z",
    "updated_at": "2026-11-22T10:00:00.000000Z"
  }
}
```

**Response Error (401):**
```json
{
  "success": false,
  "message": "Email atau kata sandi yang Anda masukkan salah."
}
```

---

## 3️⃣ PROFILE - Lihat Profil User (Protected)

**Endpoint:** `GET /api/profile`

**Headers:**
```
Content-Type: application/json
Accept: application/json
Authorization: Bearer YOUR_TOKEN_HERE
```

**Response Success (200):**
```json
{
  "success": true,
  "user": {
    "id": 1,
    "name": "Risman Dedy",
    "email": "risman@example.com",
    "no_hp": "081234567890",
    "foto": null,
    "created_at": "2026-11-22T10:00:00.000000Z",
    "updated_at": "2026-11-22T10:00:00.000000Z"
  }
}
```

**Response Error (401):**
```json
{
  "message": "Unauthenticated."
}
```

---

## 4️⃣ LOGOUT - Keluar & Hapus Token (Protected)

**Endpoint:** `POST /api/logout`

**Headers:**
```
Content-Type: application/json
Accept: application/json
Authorization: Bearer YOUR_TOKEN_HERE
```

**Body:** (Kosong)

**Response Success (200):**
```json
{
  "success": true,
  "message": "Berhasil keluar dan token telah dihapus dari server."
}
```

---

## 🛠️ CARA TESTING DI POSTMAN / THUNDER CLIENT

### A. TEST REGISTER
1. Buat request baru: **POST** `http://192.168.100.23:8000/api/register`
2. Pilih tab **Headers**, tambahkan:
   - `Content-Type: application/json`
   - `Accept: application/json`
3. Pilih tab **Body** → pilih **raw** → pilih **JSON**
4. Paste JSON body register di atas
5. Klik **Send**
6. **SIMPAN TOKEN** yang didapat dari response!

### B. TEST LOGIN
1. Buat request baru: **POST** `http://192.168.100.23:8000/api/login`
2. Set headers sama seperti register
3. Body JSON dengan email & password yang sudah didaftarkan
4. Klik **Send**
5. **SIMPAN TOKEN** yang baru

### C. TEST PROFILE (Butuh Token)
1. Buat request baru: **GET** `http://192.168.100.23:8000/api/profile`
2. Pilih tab **Headers**, tambahkan:
   - `Content-Type: application/json`
   - `Accept: application/json`
   - `Authorization: Bearer TOKEN_DARI_LOGIN`
3. Klik **Send**

### D. TEST LOGOUT (Butuh Token)
1. Buat request baru: **POST** `http://192.168.100.23:8000/api/logout`
2. Set headers sama seperti profile (dengan Authorization Bearer Token)
3. Body kosong
4. Klik **Send**

---

## ✅ CHECKLIST TESTING

- [ ] Register akun baru berhasil
- [ ] Register dengan email sama ditolak (error 422)
- [ ] Login dengan kredensial benar berhasil
- [ ] Login dengan password salah ditolak (error 401)
- [ ] Profile dengan token valid berhasil
- [ ] Profile tanpa token ditolak (error 401)
- [ ] Logout berhasil hapus token
- [ ] Akses profile setelah logout ditolak

---

## 🔍 CEK DATABASE

Buka HeidiSQL/phpMyAdmin, cek tabel:
- `users` → harus ada data user baru
- `personal_access_tokens` → harus ada token saat login, hilang saat logout

---

## 📝 CATATAN PENTING

1. **IP Address:** Ganti `192.168.100.23` dengan IP laptop Anda jika berbeda
2. **Port:** Server berjalan di port `8000`
3. **Token:** Setiap kali login, token lama akan dihapus dan diganti yang baru
4. **WiFi:** Pastikan laptop dan HP terhubung ke WiFi yang sama

---

## 🎯 NEXT STEP

Setelah semua endpoint berhasil ditest:
✅ Backend siap!
✅ Lanjut ke Frontend React Native Expo!
