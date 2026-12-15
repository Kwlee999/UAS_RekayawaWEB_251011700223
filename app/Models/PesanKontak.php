<?php

namespace App\Models;

use Database\Factories\PesanKontakFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesanKontak extends Model
{
    /** @use HasFactory<PesanKontakFactory> */
    use HasFactory;

    protected $table = 'pesan_kontaks';

    protected $fillable = [
        'nama',
        'email',
        'subjek',
        'pesan',
    ];
}
