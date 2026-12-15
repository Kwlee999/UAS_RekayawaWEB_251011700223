@extends('layouts.public')

@section('content')
    <section class="container py-5">
        <div class="text-center mb-5">
            <p class="text-primary fw-semibold text-uppercase mb-1" style="letter-spacing: 2px;">Contact</p>
            <h1 class="display-6 fw-bold mb-3">Hubungi Kami</h1>
            <p class="text-muted col-lg-8 mx-auto mb-0">Silakan kirim pesan melalui form berikut atau hubungi kami melalui informasi kontak di bawah ini.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-4">Informasi Kontak</h2>

                        <div class="d-flex mb-4">
                            
                            <div>
                                <h3 class="h6 fw-bold mb-1">Alamat</h3>
                                <p class="text-muted mb-0">Universitas Pamulang<br>Jl. Puspitek Raya No. 10, Serpong &mdash; Tangerang Selatan</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            
                            <div>
                                <h3 class="h6 fw-bold mb-1">Email</h3>
                                <p class="text-muted mb-0">sistem_informasi@unpam.ac.id</p>
                            </div>
                        </div>

                        <div class="d-flex">
                            
                            <div>
                                <h3 class="h6 fw-bold mb-1">Website</h3>
                                <p class="text-muted mb-0">www.sisteminformasi.unpam.ac.id</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-4">Form Kontak</h2>

                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                                <input type="text" name="nama" id="nama" value="{{ old('nama') }}"
                                       class="form-control @error('nama') is-invalid @enderror" placeholder="Masukkan nama Anda" required>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror" placeholder="Masukkan alamat email Anda" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="subjek" class="form-label">Subjek <span class="text-danger">*</span></label>
                                <input type="text" name="subjek" id="subjek" value="{{ old('subjek') }}"
                                       class="form-control @error('subjek') is-invalid @enderror" placeholder="Masukkan subjek pesan" required>
                                @error('subjek')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="pesan" class="form-label">Pesan <span class="text-danger">*</span></label>
                                <textarea name="pesan" id="pesan" rows="5"
                                          class="form-control @error('pesan') is-invalid @enderror" placeholder="Tulis pesan Anda..." required>{{ old('pesan') }}</textarea>
                                @error('pesan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
