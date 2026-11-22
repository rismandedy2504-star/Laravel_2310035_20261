# 🔗 PROMPT: INTEGRASI REACT NATIVE EXPO DENGAN BACKEND LARAVEL 13

## 📋 INFORMASI PROJECT

### **Backend Laravel (SUDAH SELESAI)**
- **Lokasi:** `D:\mobile2\RismanDedyAppApi`
- **Server:** http://192.168.100.23:8000
- **Base API URL:** http://192.168.100.23:8000/api
- **Framework:** Laravel 13 + Sanctum Token Authentication
- **Database:** MySQL (db_novinaldi_app)

### **Frontend React Native Expo (PERLU INTEGRASI)**
- **Lokasi:** `D:\mobile2\tugas_2310035`
- **Framework:** React Native Expo SDK 58
- **Routing:** Expo Router (file-based routing)
- **TypeScript:** Yes

---

## 🎯 TUJUAN

Hubungkan aplikasi React Native Expo dengan Backend Laravel untuk:
1. ✅ Register pengguna baru
2. ✅ Login dan simpan token di AsyncStorage
3. ✅ Auto-login saat app dibuka (jika token ada)
4. ✅ Tampilkan data user di halaman Home
5. ✅ Tampilkan profil lengkap (nama, email, no_hp)
6. ✅ Logout dan hapus token

---

## 📡 API ENDPOINTS BACKEND (SUDAH TERSEDIA)

### **1. Register**
```
POST http://192.168.100.23:8000/api/register

Headers:
- Content-Type: application/json
- Accept: application/json

Body:
{
  "name": "string",
  "email": "string",
  "no_hp": "string",
  "foto": "string|null",
  "password": "string",
  "password_confirmation": "string"
}

Response (201):
{
  "success": true,
  "message": "Registrasi akun berhasil.",
  "token": "1|xxxxxxxx",
  "user": {
    "id": 1,
    "name": "...",
    "email": "...",
    "no_hp": "...",
    "foto": null
  }
}
```

### **2. Login**
```
POST http://192.168.100.23:8000/api/login

Headers:
- Content-Type: application/json
- Accept: application/json

Body:
{
  "email": "string",
  "password": "string"
}

Response (200):
{
  "success": true,
  "message": "Login berhasil.",
  "token": "2|xxxxxxxx",
  "user": { ... }
}

Response Error (401):
{
  "success": false,
  "message": "Email atau kata sandi yang Anda masukkan salah."
}
```

### **3. Profile (Protected)**
```
GET http://192.168.100.23:8000/api/profile

Headers:
- Content-Type: application/json
- Accept: application/json
- Authorization: Bearer {token}

Response (200):
{
  "success": true,
  "user": { ... }
}
```

### **4. Logout (Protected)**
```
POST http://192.168.100.23:8000/api/logout

Headers:
- Content-Type: application/json
- Accept: application/json
- Authorization: Bearer {token}

Response (200):
{
  "success": true,
  "message": "Berhasil keluar dan token telah dihapus dari server."
}
```

---

## 📂 STRUKTUR PROJECT EXPO SAAT INI

```
D:\mobile2\tugas_2310035\
├── src/
│   ├── app/
│   │   ├── (tabs)/
│   │   │   ├── home.tsx         ← Perlu update: tampilkan data user
│   │   │   ├── produk.tsx
│   │   │   ├── profil.tsx       ← Perlu update: tampilkan profil + logout
│   │   │   ├── report.tsx
│   │   │   ├── transaksi.tsx
│   │   │   └── _layout.tsx
│   │   ├── index.tsx            ← Perlu update: cek sesi auto-login
│   │   ├── login.tsx            ← Perlu update: integrasi API
│   │   ├── register.tsx         ← Perlu update: tambah no_hp + API
│   │   └── _layout.tsx
│   ├── components/
│   ├── constants/
│   ├── hooks/
│   └── styles/
│       └── authStyles.ts        ← Perlu update: tambah loading styles
├── package.json
└── tsconfig.json
```

---

## ✅ TUGAS YANG PERLU DIKERJAKAN

### **TAHAP 1: SETUP DEPENDENCIES & FOLDER STRUKTUR**

#### 1.1 Install AsyncStorage
```bash
cd D:\mobile2\tugas_2310035
npx expo install @react-native-async-storage/async-storage
```

#### 1.2 Buat Folder & File Baru
```
src/
├── config/
│   └── api.ts              ← BUAT BARU: Base URL & endpoints
└── services/
    └── authService.ts      ← BUAT BARU: fetch() + AsyncStorage logic
```

---

### **TAHAP 2: BUAT FILE KONFIGURASI API**

**File:** `src/config/api.ts`

```typescript
// Base URL menggunakan IP WiFi laptop
// PENTING: Ganti IP ini jika laptop pindah WiFi atau IP berubah
export const API_BASE_URL = "http://192.168.100.23:8000/api";

export const API_ENDPOINTS = {
  LOGIN: `${API_BASE_URL}/login`,
  REGISTER: `${API_BASE_URL}/register`,
  PROFILE: `${API_BASE_URL}/profile`,
  LOGOUT: `${API_BASE_URL}/logout`,
};
```

**Catatan:**
- IP `192.168.100.23` adalah IP WiFi laptop saat ini
- Jika test di browser laptop (Expo Web), bisa ganti ke `http://127.0.0.1:8000/api`
- Jika test di HP fisik lewat Expo Go, HARUS pakai IP WiFi laptop
- Laptop dan HP harus terhubung ke WiFi yang sama

---

### **TAHAP 3: BUAT AUTH SERVICE**

**File:** `src/services/authService.ts`

```typescript
import { API_ENDPOINTS } from "@/config/api";
import AsyncStorage from "@react-native-async-storage/async-storage";

const AUTH_TOKEN_KEY = "@novinaldiapp_token";
const AUTH_USER_KEY = "@novinaldiapp_user";

export interface UserData {
  id: number;
  name: string;
  email: string;
  no_hp: string | null;
  foto: string | null;
}

export interface AuthResponse {
  success: boolean;
  message: string;
  token: string;
  user: UserData;
}

export interface AuthSession {
  token: string;
  user: UserData;
}

export interface LoginPayload {
  email: string;
  password: string;
}

export interface RegisterPayload {
  name: string;
  email: string;
  no_hp: string;
  password: string;
  password_confirmation: string;
}

// Helper untuk handle error dari Laravel
async function handleApiResponse<T>(response: Response): Promise<T> {
  const data = await response.json().catch(() => null);

  if (!response.ok) {
    // Error validasi Laravel (422)
    if (data?.errors) {
      const firstKey = Object.keys(data.errors)[0];
      const firstMsg = data.errors[firstKey]?.[0];
      if (firstMsg) {
        throw new Error(firstMsg);
      }
    }
    throw new Error(
      data?.message || `Permintaan gagal dengan status HTTP ${response.status}.`
    );
  }

  return data as T;
}

// 1. API Login
export async function loginApi(payload: LoginPayload): Promise<AuthResponse> {
  try {
    const response = await fetch(API_ENDPOINTS.LOGIN, {
      method: "POST",
      headers: {
        Accept: "application/json",
        "Content-Type": "application/json",
      },
      body: JSON.stringify(payload),
    });

    return await handleApiResponse<AuthResponse>(response);
  } catch (error) {
    if (error instanceof TypeError) {
      throw new Error(
        "Tidak dapat terhubung ke server Laravel. Pastikan server berjalan (--host=0.0.0.0) dan IP WiFi sudah benar."
      );
    }
    throw error;
  }
}

// 2. API Register
export async function registerApi(
  payload: RegisterPayload
): Promise<AuthResponse> {
  try {
    const response = await fetch(API_ENDPOINTS.REGISTER, {
      method: "POST",
      headers: {
        Accept: "application/json",
        "Content-Type": "application/json",
      },
      body: JSON.stringify(payload),
    });

    return await handleApiResponse<AuthResponse>(response);
  } catch (error) {
    if (error instanceof TypeError) {
      throw new Error(
        "Tidak dapat terhubung ke server Laravel. Periksa koneksi WiFi dan alamat API_BASE_URL."
      );
    }
    throw error;
  }
}

// 3. API Logout
export async function logoutApi(token: string): Promise<void> {
  try {
    await fetch(API_ENDPOINTS.LOGOUT, {
      method: "POST",
      headers: {
        Accept: "application/json",
        "Content-Type": "application/json",
        Authorization: `Bearer ${token}`,
      },
    });
  } catch {
    // Jika jaringan terputus saat logout, sesi lokal tetap dihapus
  }
}

// 4. Simpan Sesi ke AsyncStorage
export async function saveAuthSession(
  user: UserData,
  token: string
): Promise<void> {
  await AsyncStorage.multiSet([
    [AUTH_TOKEN_KEY, token],
    [AUTH_USER_KEY, JSON.stringify(user)],
  ]);
}

// 5. Baca Sesi dari AsyncStorage
export async function getAuthSession(): Promise<AuthSession | null> {
  const values = await AsyncStorage.multiGet([AUTH_TOKEN_KEY, AUTH_USER_KEY]);
  const token = values[0]?.[1];
  const userJson = values[1]?.[1];

  if (!token || !userJson) {
    return null;
  }

  try {
    return { token, user: JSON.parse(userJson) as UserData };
  } catch {
    return null;
  }
}

// 6. Hapus Sesi dari AsyncStorage
export async function clearAuthSession(): Promise<void> {
  await AsyncStorage.multiRemove([AUTH_TOKEN_KEY, AUTH_USER_KEY]);
}
```

---

### **TAHAP 4: UPDATE STYLE LOADING**

**File:** `src/styles/authStyles.ts`

Tambahkan 2 style ini di dalam object authStyles:

```typescript
primaryButtonDisabled: {
  opacity: 0.65,
},
loadingContainer: {
  flex: 1,
  justifyContent: "center",
  alignItems: "center",
  backgroundColor: "#F8FAFC",
},
```

---

### **TAHAP 5: UPDATE INDEX.TSX (AUTO-LOGIN CHECK)**

**File:** `src/app/index.tsx`

Ganti seluruh isi dengan:

```typescript
import { getAuthSession } from "@/services/authService";
import { authStyles } from "@/styles/authStyles";
import { Redirect } from "expo-router";
import { useEffect, useState } from "react";
import { ActivityIndicator, View } from "react-native";

export default function Index() {
  const [checking, setChecking] = useState(true);
  const [hasSession, setHasSession] = useState(false);

  useEffect(() => {
    getAuthSession()
      .then((session) => {
        setHasSession(Boolean(session?.token));
      })
      .finally(() => {
        setChecking(false);
      });
  }, []);

  if (checking) {
    return (
      <View style={authStyles.loadingContainer}>
        <ActivityIndicator size="large" color="#2563EB" />
      </View>
    );
  }

  return <Redirect href={hasSession ? "/home" : "/login"} />;
}
```

**Penjelasan:**
- Saat app dibuka, cek apakah token ada di AsyncStorage
- Jika ada token → redirect ke `/home`
- Jika tidak ada token → redirect ke `/login`

---

### **TAHAP 6: UPDATE LOGIN.TSX**

**File:** `src/app/login.tsx`

Di bagian atas, tambah import:
```typescript
import { loginApi, saveAuthSession } from "@/services/authService";
```

Ganti fungsi `handleLogin` dengan:

```typescript
const handleLogin = async () => {
  if (!email.trim() || !password.trim()) {
    Alert.alert(
      "Input Belum Lengkap",
      "Silakan masukkan email dan password Anda."
    );
    return;
  }

  setLoading(true);

  try {
    const result = await loginApi({
      email: email.trim(),
      password,
    });

    await saveAuthSession(result.user, result.token);
    router.replace("/home");
  } catch (error) {
    const message =
      error instanceof Error
        ? error.message
        : "Terjadi kesalahan saat masuk ke akun.";
    Alert.alert("Login Gagal", message);
  } finally {
    setLoading(false);
  }
};
```

Tambahkan state `loading`:
```typescript
const [loading, setLoading] = useState(false);
```

Update tombol "Masuk Sekarang" agar menampilkan loading:
```typescript
<TouchableOpacity
  style={[
    authStyles.primaryButton,
    loading && authStyles.primaryButtonDisabled,
  ]}
  activeOpacity={0.85}
  disabled={loading}
  onPress={handleLogin}
>
  {loading ? (
    <ActivityIndicator color="#FFFFFF" />
  ) : (
    <>
      <Text style={authStyles.primaryButtonText}>Masuk Sekarang</Text>
      <Ionicons name="arrow-forward" size={18} color="#FFFFFF" />
    </>
  )}
</TouchableOpacity>
```

---

### **TAHAP 7: UPDATE REGISTER.TSX**

**File:** `src/app/register.tsx`

Di bagian atas, tambah import:
```typescript
import { registerApi } from "@/services/authService";
```

Tambahkan state untuk Nomor HP:
```typescript
const [noHp, setNoHp] = useState("");
```

Tambahkan input field Nomor HP (setelah input Email, sebelum Password):

```typescript
{/* Nomor HP */}
<View style={authStyles.formGroup}>
  <Text style={authStyles.label}>Nomor HP / WhatsApp</Text>
  <View
    style={[
      authStyles.inputWrapper,
      focusedField === "noHp" && authStyles.inputWrapperFocused,
    ]}
  >
    <Ionicons
      name="call-outline"
      size={20}
      color={focusedField === "noHp" ? "#2563EB" : "#64748B"}
      style={authStyles.inputIcon}
    />
    <TextInput
      style={authStyles.input}
      placeholder="Contoh: 081234567890"
      placeholderTextColor="#94A3B8"
      keyboardType="phone-pad"
      editable={!loading}
      value={noHp}
      onChangeText={setNoHp}
      onFocus={() => setFocusedField("noHp")}
      onBlur={() => setFocusedField(null)}
    />
  </View>
</View>
```

Update tipe `focusedField`:
```typescript
const [focusedField, setFocusedField] = useState<
  "nama" | "email" | "noHp" | "password" | "confirm" | null
>(null);
```

Ganti fungsi `handleRegister` dengan:

```typescript
const handleRegister = async () => {
  if (
    !nama.trim() ||
    !email.trim() ||
    !noHp.trim() ||
    !password.trim() ||
    !confirmPassword.trim()
  ) {
    Alert.alert("Pendaftaran Gagal", "Semua kolom formulir wajib diisi.");
    return;
  }

  if (password.length < 6) {
    Alert.alert(
      "Kata Sandi Lemah",
      "Kata sandi minimal terdiri dari 6 karakter."
    );
    return;
  }

  if (password !== confirmPassword) {
    Alert.alert(
      "Tidak Cocok",
      "Konfirmasi kata sandi tidak sama dengan kata sandi."
    );
    return;
  }

  setLoading(true);

  try {
    const result = await registerApi({
      name: nama.trim(),
      email: email.trim(),
      no_hp: noHp.trim(),
      password,
      password_confirmation: confirmPassword,
    });

    Alert.alert(
      "Pendaftaran Berhasil!",
      `Akun atas nama ${result.user.name} telah tersimpan ke database. Silakan masuk melalui halaman Login.`,
      [{ text: "Ke Login", onPress: () => router.back() }]
    );
  } catch (error) {
    const message =
      error instanceof Error
        ? error.message
        : "Terjadi kesalahan saat mendaftarkan akun.";
    Alert.alert("Pendaftaran Gagal", message);
  } finally {
    setLoading(false);
  }
};
```

---

### **TAHAP 8: UPDATE HOME.TSX**

**File:** `src/app/(tabs)/home.tsx`

Di bagian atas, tambah import:
```typescript
import { getAuthSession, UserData } from "@/services/authService";
import { useEffect, useState } from "react";
```

Tambahkan state untuk user:
```typescript
const [user, setUser] = useState<UserData | null>(null);

useEffect(() => {
  getAuthSession().then((session) => {
    if (session) setUser(session.user);
  });
}, []);
```

Update bagian greeting/welcome card untuk menampilkan nama user:
```typescript
<Text style={homeStyles.greetingTitle}>
  Halo, {user?.name || "Selamat Datang"}!
</Text>
<Text style={homeStyles.greetingEmail}>
  {user?.email || "mahasiswa@kampus.ac.id"}
</Text>
```

---

### **TAHAP 9: UPDATE PROFIL.TSX**

**File:** `src/app/(tabs)/profil.tsx`

Di bagian atas, tambah import:
```typescript
import {
  clearAuthSession,
  getAuthSession,
  logoutApi,
  UserData,
} from "@/services/authService";
import { router } from "expo-router";
import { useEffect, useState } from "react";
import { ActivityIndicator } from "react-native";
```

Tambahkan state:
```typescript
const [user, setUser] = useState<UserData | null>(null);
const [loadingLogout, setLoadingLogout] = useState(false);

useEffect(() => {
  getAuthSession().then((session) => {
    if (session) setUser(session.user);
  });
}, []);
```

Tambahkan fungsi logout:
```typescript
const handleLogout = async () => {
  setLoadingLogout(true);
  try {
    const session = await getAuthSession();
    if (session?.token) {
      await logoutApi(session.token);
    }
    await clearAuthSession();
    router.replace("/login");
  } finally {
    setLoadingLogout(false);
  }
};
```

Update tampilan profil untuk menampilkan data user:
```typescript
<View style={tabStyles.card}>
  <View style={tabStyles.profileAvatar}>
    <Ionicons name="people" size={30} color="#2563EB" />
  </View>
  <Text style={tabStyles.sectionTitle}>
    {user?.name || "Profil Pengguna"}
  </Text>
  <Text style={tabStyles.sectionSubtitle}>
    Email: {user?.email || "-"}
    {"\n"}
    Nomor HP: {user?.no_hp || "Belum diisi"}
  </Text>
</View>
```

Tambahkan tombol Logout:
```typescript
<TouchableOpacity
  style={tabStyles.logoutButton}
  activeOpacity={0.8}
  disabled={loadingLogout}
  onPress={handleLogout}
>
  {loadingLogout ? (
    <ActivityIndicator color="#DC2626" />
  ) : (
    <>
      <Ionicons name="log-out-outline" size={20} color="#DC2626" />
      <Text style={tabStyles.logoutButtonText}>Keluar dari Akun</Text>
    </>
  )}
</TouchableOpacity>
```

---

## 🧪 CARA TESTING

### 1. Jalankan Backend Laravel
```bash
# Di terminal Laravel (Cmder Laragon atau PowerShell)
cd D:\mobile2\RismanDedyAppApi
php artisan serve --host=0.0.0.0 --port=8000
```

### 2. Jalankan Frontend Expo
```bash
# Di terminal baru
cd D:\mobile2\tugas_2310035
npx expo start
```

### 3. Test Sequence
1. ✅ Buka app → harus redirect ke Login (karena belum ada token)
2. ✅ Daftar akun baru → isi semua form → berhasil
3. ✅ Login dengan akun tadi → berhasil masuk ke Home
4. ✅ Lihat nama di Home → harus muncul nama user asli
5. ✅ Buka tab Profil → harus tampil nama, email, no_hp
6. ✅ Tutup app → buka lagi → langsung masuk Home (auto-login)
7. ✅ Klik Logout → kembali ke Login
8. ✅ Buka app lagi → harus ke Login (tidak auto-login lagi)

---

## ❌ TROUBLESHOOTING

### Error: "Tidak dapat terhubung ke server Laravel"
**Penyebab:**
- Server Laravel tidak berjalan
- IP WiFi berubah
- HP dan laptop tidak di WiFi yang sama

**Solusi:**
1. Cek server Laravel masih jalan: `php artisan serve --host=0.0.0.0 --port=8000`
2. Cek IP laptop: `ipconfig` → cari IPv4 Address
3. Update `src/config/api.ts` dengan IP yang baru
4. Pastikan HP dan laptop di WiFi yang sama

### Error: "Email sudah terdaftar"
**Normal** - email memang sudah ada di database. Gunakan email lain.

### Error: Logout tidak berfungsi
Cek apakah token dikirim dengan benar di Header Authorization.

### App stuck di loading
Cek koneksi internet dan pastikan server Laravel berjalan.

---

## ✅ CHECKLIST FINAL

- [ ] AsyncStorage terinstall
- [ ] File `src/config/api.ts` dibuat
- [ ] File `src/services/authService.ts` dibuat
- [ ] Style loading ditambahkan di `authStyles.ts`
- [ ] `index.tsx` diupdate (auto-login check)
- [ ] `login.tsx` diupdate (integrasi API)
- [ ] `register.tsx` diupdate (tambah no_hp + API)
- [ ] `home.tsx` diupdate (tampil nama user)
- [ ] `profil.tsx` diupdate (tampil data + logout)
- [ ] Test register berhasil
- [ ] Test login berhasil
- [ ] Test auto-login berhasil
- [ ] Test logout berhasil

---

## 📞 INFORMASI KONTAK

**Backend API:**
- Base URL: http://192.168.100.23:8000/api
- Server running: Port 8000
- Database: MySQL (db_novinaldi_app)

**Lokasi Project:**
- Backend: D:\mobile2\RismanDedyAppApi
- Frontend: D:\mobile2\tugas_2310035

---

**STATUS:** Backend 100% selesai dan sudah ditest dengan Postman. Tinggal implementasi frontend sesuai prompt ini.

**ESTIMASI WAKTU:** 30-45 menit untuk implementasi semua file.

---

*Dibuat: 22 November 2026*
*Modul: Praktikum Aplikasi Mobile 2 - Modul 11*
*Mahasiswa: Risman Dedy (2310035)*
