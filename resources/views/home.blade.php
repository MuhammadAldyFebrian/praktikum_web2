@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<div class="row mb-4">

    <div class="col-lg-12">

        <div class="card border-0 shadow-sm dashboard-header">

            <div class="card-body p-4">

                <h2 class="fw-bold mb-2">

                    👋 Selamat Datang,
                    {{ Auth::user()->name }}

                </h2>

                <p class="text-muted mb-2">

                    Senang melihat Anda kembali.

                </p>

                <h6 id="clock"
                    class="text-primary fw-semibold">

                </h6>

            </div>

        </div>

    </div>

</div>

<div class="row g-4">

    <div class="col-lg-4">

        <div class="card dashboard-card border-0 shadow-sm">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div>

                        <small class="text-muted">

                            Mahasiswa

                        </small>

                        <h2 class="fw-bold mt-2">

                            {{ $jumlahMahasiswa }}

                        </h2>

                    </div>

                    <div class="dashboard-icon bg-primary">

                        <i class="bi bi-mortarboard-fill"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card dashboard-card border-0 shadow-sm">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div>

                        <small class="text-muted">

                            Nilai

                        </small>

                        <h2 class="fw-bold mt-2">

                            {{ $jumlahNilai }}

                        </h2>

                    </div>

                    <div class="dashboard-icon bg-success">

                        <i class="bi bi-journal-check"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card dashboard-card border-0 shadow-sm">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div>

                        <small class="text-muted">

                            User

                        </small>

                        <h2 class="fw-bold mt-2">

                            {{ $jumlahUser }}

                        </h2>

                    </div>

                    <div class="dashboard-icon bg-warning">

                        <i class="bi bi-person-fill"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="row mt-4">

    <div class="col-lg-12">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white">

                <h5 class="mb-0">

                    <i class="bi bi-activity me-2"></i>

                    Aktivitas Sistem

                </h5>

            </div>

            <div class="card-body">

                <ul class="list-group list-group-flush">

                    <li class="list-group-item">

                        ✅ Login berhasil

                    </li>

                    <li class="list-group-item">

                        ✅ Profile berhasil diperbarui

                    </li>

                    <li class="list-group-item">

                        ✅ Password berhasil diperbarui

                    </li>

                    <li class="list-group-item">

                        🚀 Selamat datang di Praktikum Web 2

                    </li>

                </ul>

            </div>

        </div>

    </div>

</div>

@push('scripts')

<script src="{{ asset('assets/js/dashboard.js') }}"></script>

@endpush

@endsection
