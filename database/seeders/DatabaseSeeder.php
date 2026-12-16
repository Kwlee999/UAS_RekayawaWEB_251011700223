<?php

namespace Database\Seeders;

use App\Models\AplikasiMobile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@example.com',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        $aplikasis = [
            [
                'nama_aplikasi' => 'WhatsApp Messenger',
                'developer' => 'Meta Platforms',
                'versi' => '2.25.1',
                'deskripsi' => 'Aplikasi pesan instan untuk mengirim pesan teks, panggilan suara, panggilan video, dan berbagi dokumen dengan kontak di seluruh dunia.',
                'gambar' => 'images/whatsapp.jpeg',
            ],
            [
                'nama_aplikasi' => 'Instagram',
                'developer' => 'Meta Platforms',
                'versi' => '354.0',
                'deskripsi' => 'Aplikasi berbagi foto dan video pendek yang memungkinkan pengguna mengunggah konten, membuat story, reels, dan berinteraksi dengan pengikut.',
                'gambar' => 'images/instagram.jpeg',
            ],
            [
                'nama_aplikasi' => 'Tokopedia',
                'developer' => 'Tokopedia',
                'versi' => '3.272.0',
                'deskripsi' => 'Aplikasi e-commerce Indonesia untuk membeli berbagai kebutuhan seperti elektronik, fashion, makanan, dan produk rumah tangga dari banyak toko.',
                'gambar' => 'images/tokopedia.jpeg',
            ],
            [
                'nama_aplikasi' => 'Gojek',
                'developer' => 'PT GoTo Gojek Tokopedia',
                'versi' => '4.85.0',
                'deskripsi' => 'Aplikasi super app dengan layanan transportasi online, pesan-antar makanan, kirim paket, dan pembayaran digital GoPay.',
                'gambar' => 'images/Gojek.jpeg',
            ],
            [
                'nama_aplikasi' => 'Spotify',
                'developer' => 'Spotify AB',
                'versi' => '8.9.86',
                'deskripsi' => 'Aplikasi streaming musik dan podcast yang menyediakan jutaan lagu dari berbagai artis, playlist, dan rekomendasi personal untuk pengguna.',
                'gambar' => 'images/spotify.jpeg',
            ],
            [
                'nama_aplikasi' => 'Mobile Legends: Bang Bang',
                'developer' => 'Moonton',
                'versi' => '1.8.30',
                'deskripsi' => 'Game MOBA mobile 5 lawan 5 di mana pemain memilih hero, bekerja sama dalam tim, dan menghancurkan basis lawan untuk memenangkan pertandingan.',
                'gambar' => 'images/mlbb.jpeg',
            ],
            [
                'nama_aplikasi' => 'YouTube',
                'developer' => 'Google LLC',
                'versi' => '20.24.35',
                'deskripsi' => 'Aplikasi streaming video untuk menonton, mengunggah, dan membagikan video dari berbagai kreator, termasuk musik, berita, dan hiburan.',
                'gambar' => 'images/youtube.jpeg',
            ],
        ];

        foreach ($aplikasis as $aplikasi) {
            AplikasiMobile::updateOrCreate(
                ['nama_aplikasi' => $aplikasi['nama_aplikasi']],
                [
                    'gambar' => is_file(public_path($aplikasi['gambar'])) ? $aplikasi['gambar'] : null,
                    'developer' => $aplikasi['developer'],
                    'versi' => $aplikasi['versi'],
                    'deskripsi' => $aplikasi['deskripsi'],
                ]
            );
        }
    }
}
