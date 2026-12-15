@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1">Tambah Data Aplikasi Mobile</h1>
        <p class="text-muted mb-0">Isi form berikut dengan lengkap. Kolom bertanda * wajib diisi.</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('aplikasi-mobile.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="nama_aplikasi" class="form-label">Nama Aplikasi <span class="text-danger">*</span></label>
                    <input type="text" name="nama_aplikasi" id="nama_aplikasi" value="{{ old('nama_aplikasi') }}"
                           class="form-control @error('nama_aplikasi') is-invalid @enderror" placeholder="Contoh: WhatsApp Messenger" required>
                    @error('nama_aplikasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="developer" class="form-label">Developer <span class="text-danger">*</span></label>
                    <input type="text" name="developer" id="developer" value="{{ old('developer') }}"
                           class="form-control @error('developer') is-invalid @enderror" placeholder="Contoh: Meta Platforms" required>
                    @error('developer')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="versi" class="form-label">Versi <span class="text-danger">*</span></label>
                    <input type="text" name="versi" id="versi" value="{{ old('versi') }}"
                           class="form-control @error('versi') is-invalid @enderror" placeholder="Contoh: 2.25.1" required>
                    @error('versi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                    <textarea name="deskripsi" id="deskripsi" rows="4"
                              class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Jelaskan fungsi aplikasi..." required>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="gambar" class="form-label">Gambar</label>
                    <input type="file" name="gambar" id="gambar" accept="image/*"
                           class="form-control @error('gambar') is-invalid @enderror">
                    <div class="form-text">Format JPG, JPEG, PNG, GIF, atau WEBP. Ukuran maksimal 2 MB. Boleh dikosongkan.</div>
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Data
                </button>
                <a href="{{ route('aplikasi-mobile.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </form>
        </div>
    </div>
@endsection
