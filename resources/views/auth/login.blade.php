@extends('layouts.app')

@section('title','Login')

@section('content')

<div class="row justify-content-center align-items-center min-vh-100">

    <div class="col-md-5">

        <div class="card auth-card shadow">

            <div class="auth-header text-center">

                <i class="bi bi-person-circle display-4"></i>

                <h3 class="mt-2 mb-0">

                    Login

                </h3>

                <small>

                    Silakan masuk ke akun Anda

                </small>

            </div>

            <div class="card-body p-4">

                <form action="{{ route('login.process') }}" method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">

                            Email

                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                <i class="bi bi-envelope-fill"></i>

                            </span>

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                required>

                            @error('email')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                            @enderror

                        </div>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">

                            Password

                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                <i class="bi bi-lock-fill"></i>

                            </span>

                            <input
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                required>

                            @error('password')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                            @enderror

                        </div>

                    </div>

                    <button class="btn btn-primary w-100 auth-btn">

                        <i class="bi bi-box-arrow-in-right me-2"></i>

                        Login

                    </button>

                </form>

                <hr>

                <p class="text-center mb-0">

                    Belum punya akun?

                    <a href="{{ route('register') }}">

                        Daftar Sekarang

                    </a>

                </p>

            </div>

        </div>

    </div>

</div>

@endsection
