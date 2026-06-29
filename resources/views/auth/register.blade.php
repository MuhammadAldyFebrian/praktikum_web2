@extends('layouts.app')

@section('title','Register')

@section('content')

<div class="row justify-content-center align-items-center min-vh-100">

    <div class="col-md-6">

        <div class="card auth-card shadow">

            <div class="auth-header-register text-center">

                <i class="bi bi-person-plus-fill display-4"></i>

                <h3 class="mt-2 mb-0">

                    Register

                </h3>

                <small>

                    Buat akun baru

                </small>

            </div>

            <div class="card-body p-4">

                <form action="{{ route('register.store') }}" method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">

                            Nama Lengkap

                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            required>

                        @error('name')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Email

                        </label>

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

                    <div class="mb-3">

                        <label class="form-label">

                            Password

                        </label>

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

                    <div class="mb-4">

                        <label class="form-label">

                            Konfirmasi Password

                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            required>

                    </div>

                    <button class="btn btn-success w-100 auth-btn">

                        <i class="bi bi-person-check-fill me-2"></i>

                        Register

                    </button>

                </form>

                <hr>

                <p class="text-center mb-0">

                    Sudah punya akun?

                    <a href="{{ route('login') }}">

                        Login

                    </a>

                </p>

            </div>

        </div>

    </div>

</div>

@endsection
