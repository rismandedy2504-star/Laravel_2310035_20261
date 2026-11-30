<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProfilePhotoService
{
    /**
     * Upload dan proses foto profil:
     * - Validasi format (jpg, jpeg, webp)
     * - Crop 1:1
     * - Resize max 512x512
     * - Konversi ke WebP quality 80
     * - Simpan ke storage/app/public/profiles/
     * 
     * @param UploadedFile $file
     * @param string|null $oldPhotoPath
     * @return string Path relatif foto yang disimpan
     */
    public function uploadAndProcessPhoto(UploadedFile $file, ?string $oldPhotoPath = null): string
    {
        // Validasi extension
        $allowedExtensions = ['jpg', 'jpeg', 'webp'];
        $extension = strtolower($file->getClientOriginalExtension());
        
        if (!in_array($extension, $allowedExtensions)) {
            throw new \InvalidArgumentException('Format foto tidak valid. Hanya JPG, JPEG, dan WebP yang diperbolehkan.');
        }

        // Validasi ukuran maksimal 5MB
        if ($file->getSize() > 5 * 1024 * 1024) {
            throw new \InvalidArgumentException('Ukuran foto terlalu besar. Maksimal 5MB.');
        }

        // Buat ImageManager dengan GD driver
        $manager = new ImageManager(new Driver());
        
        // Load image
        $image = $manager->read($file->getRealPath());
        
        // Get dimensions
        $width = $image->width();
        $height = $image->height();
        
        // Crop menjadi 1:1 (square) dari tengah
        $minDimension = min($width, $height);
        $image->cover($minDimension, $minDimension);
        
        // Resize ke maksimal 512x512 (maintain aspect ratio)
        if ($minDimension > 512) {
            $image->scale(512, 512);
        }
        
        // Generate unique filename
        $filename = 'profile_' . uniqid() . '_' . time() . '.webp';
        
        // Convert ke WebP dengan quality 80
        $webpData = $image->toWebp(80);
        
        // Simpan ke storage/app/public/profiles/
        $path = 'profiles/' . $filename;
        Storage::disk('public')->put($path, $webpData);
        
        // Hapus foto lama jika ada
        if ($oldPhotoPath && Storage::disk('public')->exists($oldPhotoPath)) {
            Storage::disk('public')->delete($oldPhotoPath);
        }
        
        return $path;
    }

    /**
     * Hapus foto profil
     * 
     * @param string|null $photoPath
     * @return void
     */
    public function deletePhoto(?string $photoPath): void
    {
        if ($photoPath && Storage::disk('public')->exists($photoPath)) {
            Storage::disk('public')->delete($photoPath);
        }
    }

    /**
     * Get full URL foto profil
     * 
     * @param string|null $photoPath
     * @return string|null
     */
    public function getPhotoUrl(?string $photoPath): ?string
    {
        if (!$photoPath) {
            return null;
        }

        return Storage::disk('public')->url($photoPath);
    }
}
