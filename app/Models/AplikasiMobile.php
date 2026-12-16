<?php

namespace App\Models;

use Database\Factories\AplikasiMobileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AplikasiMobile extends Model
{
    /** @use HasFactory<AplikasiMobileFactory> */
    use HasFactory;

    protected $table = 'aplikasi_mobiles';

    protected $primaryKey = 'id_aplikasi';

    protected $fillable = [
        'gambar',
        'nama_aplikasi',
        'developer',
        'versi',
        'deskripsi',
    ];

    public function getGambarUrlAttribute(): string
    {
        $publicImagePath = $this->getPublicImageRelativePath();

        if ($publicImagePath !== null) {
            return asset($publicImagePath);
        }

        if ($this->gambar) {
            return asset('storage/'.$this->gambar);
        }

        return asset('images/no-image.png');
    }

    public function getGambarPathAttribute(): string
    {
        $publicImagePath = $this->getPublicImageRelativePath();

        if ($publicImagePath !== null) {
            $path = public_path($publicImagePath);

            return is_file($path) ? $path : public_path('images/no-image.png');
        }

        if ($this->gambar) {
            $path = storage_path('app/public/'.$this->gambar);

            if (is_file($path)) {
                return $path;
            }
        }

        return public_path('images/no-image.png');
    }

    private function getPublicImageRelativePath(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        $imagePath = ltrim(str_replace('\\', '/', $this->gambar), '/');

        if (str_starts_with($imagePath, 'public/images/')) {
            $imagePath = substr($imagePath, strlen('public/'));
        }

        if (str_starts_with($imagePath, 'images/')) {
            return $imagePath;
        }

        if (basename($imagePath) === $imagePath && is_file(public_path('images/'.$imagePath))) {
            return 'images/'.$imagePath;
        }

        return null;
    }
}
