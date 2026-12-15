@extends('layouts.public')

@section('content')
    <section class="container py-5">
        <div class="text-center mb-5">
            <p class="text-primary fw-semibold text-uppercase mb-1" style="letter-spacing: 2px;">About</p>
            <h1 class="display-6 fw-bold mb-3">Tentang Kami</h1>
            <p class="text-muted col-lg-8 mx-auto mb-0">
                Aplikasi web <strong>Data Aplikasi Mobile</strong> dibuat untuk memenuhi penugasan UAS mata kuliah Rekayasa Web.
                Aplikasi ini menampilkan katalog data aplikasi mobile yang dapat dilihat publik, dilengkapi halaman pengelolaan
                data (CRUD) yang hanya dapat diakses setelah login.
            </p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-7">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-3">Profil Aplikasi</h2>
                        <p class="text-muted">
                            Data aplikasi mobile yang ditampilkan meliputi ID Aplikasi, gambar, nama aplikasi, developer,
                            versi, dan deskripsi. Halaman depan (publik) berisi katalog aplikasi dalam bentuk kartu yang
                            memiliki halaman sendiri, sedangkan pengelolaan data dilakukan melalui halaman admin setelah
                            pengguna login dengan fitur Create, Read, Update, Delete (CRUD), validasi input, pencarian
                            DataTables, upload gambar, dan export laporan PDF.
                        </p>
                        <p class="text-muted mb-0">
                            Aplikasi ini dibangun menggunakan framework Laravel versi 13 dengan antarmuka Bootstrap 5,
                            database MySQL, serta library DomPDF untuk laporan PDF.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-3">Identitas Penugasan</h2>
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th style="width: 150px;">NIM</th>
                                <td>: 251011700223</td>
                            </tr>
                            <tr>
                                <th>Mata Kuliah</th>
                                <td>: Rekayasa Web</td>
                            </tr>
                            <tr>
                                <th>Program Studi</th>
                                <td>: Sistem Informasi S-1</td>
                            </tr>
                            <tr>
                                <th>Fakultas</th>
                                <td>: Ilmu Komputer</td>
                            </tr>
                            <tr>
                                <th>Universitas</th>
                                <td>: Universitas Pamulang</td>
                            </tr>
                            <tr>
                                <th>Dosen Pengampu</th>
                                <td>: Afif Efendi, S.Kom., M.Kom.</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-2 g-4 mb-5 text-center">
            <div class="col">
                <div class="card shadow-sm h-100">
                    <div class="card-body py-4">
                        
                        <h3 class="fw-bold mt-2 mb-0">{{ $jumlahAplikasi }}</h3>
                        <p class="text-muted mb-0">Total Aplikasi Mobile</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card shadow-sm h-100">
                    <div class="card-body py-4">
                        
                        <h3 class="fw-bold mt-2 mb-0">{{ $jumlahDeveloper }}</h3>
                        <p class="text-muted mb-0">Total Developer</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
