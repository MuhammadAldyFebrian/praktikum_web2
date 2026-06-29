@extends('layouts.app')

@section('title','Login')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-5">

        <div class="card shadow">

            <div class="card-header bg-primary text-white text-center">

                <h4>Login</h4>

            </div>

            <div class="card-body">

                <form action="{{ route('login.process') }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">

                            Email

                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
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

                    <button class="btn btn-primary w-100">

                        Login

                    </button>

                </form>

                <hr>

                <p class="text-center mb-0">

                    Belum punya akun?

                    <a href="{{ route('register') }}">

                        Register

                    </a>

                </p>

            </div>

        </div>

    </div>

</div>

@endsection
