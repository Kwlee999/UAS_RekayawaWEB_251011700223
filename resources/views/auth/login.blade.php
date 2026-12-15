@extends('layouts.public')

@section('content')
    <section class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            
                            <h2 class="fw-bold mt-2">Form Login</h2>
                            <p class="text-muted small">Masuk untuk mengelola Data Aplikasi Mobile.</p>
                        </div>

                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" name="username" id="username" value="{{ old('username') }}"
                                       class="form-control @error('username') is-invalid @enderror" placeholder="Masukkan username" required autofocus>
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" id="password"
                                       class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                                <label class="form-check-label" for="remember">Ingat saya</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Login
                            </button>
                        </form>

                        <div class="alert alert-info small mt-4 mb-0">
                            
                            Akun demo penguji &mdash; Username: <strong>admin</strong> &middot; Password: <strong>admin123</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
