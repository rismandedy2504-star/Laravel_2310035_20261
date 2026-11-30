<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProfilePhotoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    protected $photoService;

    public function __construct(ProfilePhotoService $photoService)
    {
        $this->photoService = $photoService;
    }

    /**
     * Update profil user (nama, email, no_hp)
     * 
     * PUT /api/profile
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'no_hp' => 'required|string|max:20',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh pengguna lain.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui.',
            'user' => $user->fresh(),
        ], 200);
    }

    /**
     * Update password user
     * 
     * PUT /api/profile/password
     */
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Verifikasi password lama
        if (!Hash::check($validated['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['Password lama yang Anda masukkan salah.'],
            ]);
        }

        // Update password
        $user->update([
            'password' => $validated['new_password'], // Otomatis di-hash oleh cast 'hashed'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diubah.',
        ], 200);
    }

    /**
     * Upload foto profil
     * 
     * POST /api/profile/photo
     */
    public function uploadPhoto(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'foto' => 'required|file|mimes:jpg,jpeg,webp,png|max:5120', // max 5MB
        ], [
            'foto.required' => 'Foto wajib dipilih.',
            'foto.file' => 'File yang diunggah harus berupa file.',
            'foto.mimes' => 'Format foto hanya boleh JPG, JPEG, PNG, atau WebP.',
            'foto.max' => 'Ukuran foto maksimal 5MB.',
        ]);

        try {
            $file = $request->file('foto');
            $oldPhotoPath = $user->foto;

            // Upload dan proses foto
            $photoPath = $this->photoService->uploadAndProcessPhoto($file, $oldPhotoPath);

            // Update path foto di database
            $user->update([
                'foto' => $photoPath,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Foto profil berhasil diperbarui.',
                'user' => $user->fresh(),
                'photo_url' => $this->photoService->getPhotoUrl($photoPath),
            ], 200);

        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengunggah foto: ' . $e->getMessage(),
            ], 500);
        }
    }
}
