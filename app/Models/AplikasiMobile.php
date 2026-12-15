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
        if ($this->gambar && str_starts_with($this->gambar, 'images/')) {
            return asset($this->gambar);
        }

        if ($this->gambar) {
            return asset('storage/'.$this->gambar);
        }

        return asset('images/no-image.png');
    }

    public function getGambarPathAttribute(): string
    {
        if ($this->gambar && str_starts_with($this->gambar, 'images/')) {
            $path = public_path($this->gambar);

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
}
