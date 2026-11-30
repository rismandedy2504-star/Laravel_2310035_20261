# 🔧 PANDUAN FIX UPLOAD FOTO PROFIL - MODUL 12

## 📋 MASALAH YANG TERJADI

Error yang muncul di aplikasi React Native Expo:

```
Upload photo error: {
  "success": false,
  "message": "Endpoint upload foto belum tersedia di backend Laravel. 
              Silakan hubungi developer backend untuk menambahkan 
              route POST /api/profile/photo"
}
```

---

## ✅ YANG SUDAH DIKERJAKAN DI BACKEND

### 1. File Yang Sudah Dibuat:
- ✅ `app/Services/ProfilePhotoService.php`
- ✅ `app/Http/Controllers/Api/ProfileController.php`

### 2. Routes Yang Sudah Ditambahkan:
- ✅ `PUT /api/profile` - Update profil
- ✅ `PUT /api/profile/password` - Ganti password
- ✅ `POST /api/profile/photo` - Upload foto

### 3. Library Yang Sudah Terinstall:
- ✅ Intervention Image 4.4.1
- ✅ Storage link sudah dibuat

### 4. Bug Yang Sudah Diperbaiki:
- ✅ Syntax error di `ProfilePhotoService.php` baris 66
- ✅ Field name diubah dari `photo` → `foto` (sesuai frontend)

---

## 🔥 LANGKAH-LANGKAH PERBAIKAN

### **LANGKAH 1: Restart Server Laravel**

Buka terminal di folder backend Laravel:

```bash
cd D:\mobile2\RismanDedyAppApi
```

Jalankan server dengan PHP 8.3.30:

```bash
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan serve --host=0.0.0.0 --port=8000
```

**PENTING:** Jangan tutup terminal ini! Biarkan server tetap berjalan.

Pastikan muncul:
```
INFO  Server running on [http://0.0.0.0:8000].
```

---

### **LANGKAH 2: Cek IP Address Laptop**

Buka CMD/PowerShell baru, ketik:

```bash
ipconfig
```

Cari **IPv4 Address** pada adapter Wi-Fi:
```
Wireless LAN adapter Wi-Fi:
   IPv4 Address. . . . . . . . . . . : 192.168.100.23
```

**CATAT IP INI!** Contoh: `192.168.100.23`

---

### **LANGKAH 3: Verifikasi Endpoint Tersedia**

Di terminal Laravel, jalankan:

```bash
php artisan route:list --path=api
```

**Pastikan ada endpoint ini:**
```
POST    api/profile/photo ... Api\ProfileController@uploadPhoto
```

Jika **TIDAK ADA**, berarti routes belum di-update. Lakukan:

```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

Lalu restart server.

---

### **LANGKAH 4: Test Endpoint Dengan Browser**

Buka browser di laptop, akses:

```
http://127.0.0.1:8000/api/profile
```

Atau dari HP (pastikan WiFi sama):

```
http://192.168.100.23:8000/api/profile
```

**Jika muncul JSON response atau error 401 Unauthenticated** → ✅ **SERVER JALAN!**

**Jika tidak bisa diakses** → ❌ **SERVER MATI atau IP salah!**

---

### **LANGKAH 5: Test Upload Dengan Postman**

#### **A. Dapatkan Token Dulu**

Request Login:
```
POST http://192.168.100.23:8000/api/login

Headers:
  Content-Type: application/json
  Accept: application/json

Body (JSON):
{
  "email": "risman@example.com",
  "password": "password123"
}
```

**Copy token** dari response.

---

#### **B. Test Upload Foto**

Request Upload:
```
POST http://192.168.100.23:8000/api/profile/photo

Headers:
  Authorization: Bearer {TOKEN_DARI_LOGIN}
  Accept: application/json
  (JANGAN set Content-Type!)

Body (form-data):
  Key: foto (type: File)
  Value: [Pilih file gambar JPG/PNG/WebP max 5MB]
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Foto profil berhasil diperbarui.",
  "user": {
    "id": 1,
    "name": "Risman Dedy",
    "foto": "profiles/profile_xyz_1234567890.webp",
    ...
  },
  "photo_url": "http://192.168.100.23:8000/storage/profiles/profile_xyz_1234567890.webp"
}
```

**Jika berhasil di Postman** → ✅ **Backend OK!** Masalah di Frontend.

**Jika gagal di Postman** → ❌ **Backend masih error!** Lanjut ke troubleshooting.

---

## 🔧 TROUBLESHOOTING BACKEND

### **Error 1: "Class 'Intervention\Image\ImageManager' not found"**

**Penyebab:** Library Intervention Image belum terinstall.

**Solusi:**
```bash
composer require intervention/image
```

---

### **Error 2: "Storage disk [public] not found"**

**Penyebab:** Storage link belum dibuat.

**Solusi:**
```bash
php artisan storage:link
```

Cek apakah folder `public/storage` sudah muncul.

---

### **Error 3: "Call to undefined function imagewebp()"**

**Penyebab:** PHP GD extension tidak support WebP.

**Solusi:**

1. Cek support WebP:
```bash
php -r "echo function_exists('imagewebp') ? 'WebP: OK' : 'WebP: NOT SUPPORTED';"
```

2. Jika tidak support, ada 2 opsi:
   - **A.** Update PHP GD (di Laragon: download versi terbaru)
   - **B.** Ubah ProfilePhotoService untuk fallback ke JPEG

**Fallback ke JPEG** (jika WebP tidak support):

Buka file `app/Services/ProfilePhotoService.php`, cari baris:

```php
// Convert ke WebP dengan quality 80
$webpData = $image->toWebp(80);

// Generate unique filename
$filename = 'profile_' . uniqid() . '_' . time() . '.webp';
```

Ganti dengan:

```php
// Try WebP first, fallback to JPEG
try {
    $imageData = $image->toWebp(80);
    $extension = 'webp';
} catch (\Exception $e) {
    $imageData = $image->toJpeg(85);
    $extension = 'jpg';
}

// Generate unique filename
$filename = 'profile_' . uniqid() . '_' . time() . '.' . $extension;
```

---

### **Error 4: Foto Tidak Muncul di URL**

**URL foto:** `http://192.168.100.23:8000/storage/profiles/nama_file.webp`

**Jika 404 Not Found:**

1. Cek storage link:
```bash
# Windows
dir public\storage

# Jika tidak ada, jalankan:
php artisan storage:link
```

2. Cek file benar-benar ada:
```bash
dir storage\app\public\profiles
```

---

### **Error 5: "SQLSTATE[42S22]: Column not found: 'foto'"**

**Penyebab:** Kolom `foto` belum ada di tabel users.

**Solusi:**

Buka HeidiSQL/phpMyAdmin, cek struktur tabel `users`.

Jika kolom `foto` tidak ada, tambahkan manual:

```sql
ALTER TABLE users ADD COLUMN foto VARCHAR(255) NULL AFTER email;
```

Atau buat migration:

```bash
php artisan make:migration add_foto_to_users_table
```

Isi migration:
```php
public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('foto')->nullable()->after('email');
    });
}
```

Jalankan:
```bash
php artisan migrate
```

---

## 📱 TROUBLESHOOTING FRONTEND REACT NATIVE

### **Error: "Endpoint upload foto belum tersedia"**

**Kemungkinan Penyebab:**

#### **1. Base URL Salah**

Cek file: `src/config/api.ts`

```typescript
export const API_BASE_URL = "http://192.168.100.23:8000/api";
```

**Pastikan IP sesuai dengan hasil `ipconfig`!**

---

#### **2. Endpoint Path Salah**

Cek file: `src/services/authService.ts` atau file upload foto

Pastikan endpoint adalah:
```typescript
const response = await fetch(`${API_BASE_URL}/profile/photo`, {
  method: 'POST',
  // ...
});
```

**BUKAN:**
```typescript
// ❌ SALAH
fetch(`${API_BASE_URL}/profile-photo`)
fetch(`${API_BASE_URL}/upload-photo`)
fetch(`${API_BASE_URL}/profile/upload`)
```

---

#### **3. Token Tidak Dikirim**

Pastikan header Authorization ada:

```typescript
const token = await AsyncStorage.getItem('@auth_token');

const response = await fetch(url, {
  method: 'POST',
  headers: {
    'Authorization': `Bearer ${token}`,  // ← PENTING!
    'Accept': 'application/json',
  },
  body: formData
});
```

---

#### **4. Field Name Salah**

Backend menerima field `foto`, pastikan FormData menggunakan key yang sama:

```typescript
const formData = new FormData();

// ✅ BENAR
formData.append('foto', {
  uri: imageUri,
  type: 'image/jpeg',
  name: 'photo.jpg'
} as any);

// ❌ SALAH
formData.append('photo', ...)   // key salah!
formData.append('image', ...)   // key salah!
formData.append('file', ...)    // key salah!
```

---

#### **5. Content-Type Di-set Manual**

**JANGAN** set Content-Type untuk multipart/form-data!

```typescript
// ❌ SALAH
headers: {
  'Content-Type': 'multipart/form-data',  // HAPUS INI!
  'Authorization': `Bearer ${token}`
}

// ✅ BENAR
headers: {
  'Authorization': `Bearer ${token}`,
  'Accept': 'application/json'
  // Content-Type otomatis
}
```

---

#### **6. Format URI Gambar Salah (Expo SDK 58)**

Format untuk Expo SDK 58:

```typescript
// Setelah pilih gambar dengan expo-image-picker
const result = await ImagePicker.launchImageLibraryAsync({
  mediaTypes: ImagePicker.MediaTypeOptions.Images,
  allowsEditing: true,
  aspect: [1, 1],
  quality: 1,
});

if (!result.canceled) {
  const formData = new FormData();
  
  // ✅ BENAR - Expo SDK 58
  formData.append('foto', {
    uri: result.assets[0].uri,           // ← assets[0]
    type: 'image/jpeg',
    name: 'photo.jpg'
  } as any);
  
  // Upload...
}
```

---

#### **7. Permissions Belum Di-set**

Cek file `app.json`:

```json
{
  "expo": {
    "plugins": [
      [
        "expo-image-picker",
        {
          "photosPermission": "Aplikasi membutuhkan akses galeri.",
          "cameraPermission": "Aplikasi membutuhkan akses kamera."
        }
      ]
    ]
  }
}
```

Jika baru ditambah, rebuild:

```bash
npx expo prebuild --clean
```

---

## 🧪 CHECKLIST LENGKAP

### **Backend:**
- [ ] Server Laravel berjalan di port 8000
- [ ] Endpoint `POST /api/profile/photo` ada di route list
- [ ] Intervention Image terinstall
- [ ] Storage link sudah dibuat
- [ ] PHP GD support WebP (atau sudah fallback ke JPEG)
- [ ] Kolom `foto` ada di tabel users
- [ ] Test upload berhasil di Postman

### **Frontend:**
- [ ] expo-image-picker terinstall
- [ ] Permissions sudah di-set di app.json
- [ ] Base URL sesuai IP laptop
- [ ] Endpoint path benar: `/profile/photo`
- [ ] Token dikirim di header Authorization
- [ ] Field name: `foto` (bukan `photo`)
- [ ] Tidak ada Content-Type di headers
- [ ] Format URI sesuai Expo SDK 58
- [ ] HP dan Laptop di WiFi yang sama

---

## 🎯 TESTING STEP-BY-STEP

### **1. Test Server (Di Laptop)**

```bash
# Terminal 1: Jalankan server
php artisan serve --host=0.0.0.0 --port=8000

# Terminal 2: Cek route
php artisan route:list --path=api

# Terminal 3: Test dengan curl
curl -X POST http://127.0.0.1:8000/api/profile/photo
```

Expected response: `401 Unauthenticated` (OK, endpoint ada!)

---

### **2. Test Dari HP**

Buka browser di HP, akses:
```
http://192.168.100.23:8000
```

Jika bisa diakses → ✅ Jaringan OK!

---

### **3. Test Login & Upload di Postman**

1. Login → Dapat token
2. Upload foto dengan token
3. Jika berhasil → Backend OK!

---

### **4. Test di Aplikasi Expo**

1. Restart Expo Metro bundler
2. Reload app (Shake device → Reload)
3. Coba upload foto

---

## 📞 JIKA MASIH ERROR

**Ambil informasi ini:**

1. **Screenshot error lengkap** dari Expo
2. **Log dari terminal Laravel** saat upload
3. **Network request** dari Expo (inspect element jika di web)
4. **Hasil `php artisan route:list --path=api`**
5. **Hasil test Postman** (screenshot)

Dengan informasi lengkap, masalah bisa diidentifikasi dengan tepat.

---

## ✅ JIKA BERHASIL

Foto akan:
- ✅ Disimpan di `storage/app/public/profiles/`
- ✅ Ter-crop 1:1 (square)
- ✅ Ter-resize max 512x512px
- ✅ Ter-convert ke WebP (atau JPEG jika WebP not supported)
- ✅ URL bisa diakses: `http://IP:8000/storage/profiles/nama_file.webp`
- ✅ Kolom `foto` di database ter-update
- ✅ Foto lama otomatis terhapus

---

**Dibuat:** 25 November 2026  
**Project:** RismanDedyAppApi (Backend Laravel 13)  
**Modul:** 12 - Upload Foto Profil dengan Konversi WebP
