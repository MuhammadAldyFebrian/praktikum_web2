@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<div class="row mb-4">

    <div class="col-lg-12">

        <div class="card border-0 shadow dashboard-header text-white">

            <div class="card-body p-5">

                <div class="d-flex justify-content-between align-items-center flex-wrap">

                    <div>

                        <h2 class="fw-bold mb-2">

                            <span id="greeting"></span>,
                            {{ Auth::user()->name }}

                        </h2>

                        <p class="mb-1 opacity-75">

                            Selamat datang di Sistem Informasi Akademik

                        </p>

                        <h6 id="clock" class="fw-semibold mb-0"></h6>

                    </div>

                    <div class="text-center">

                        <i class="bi bi-mortarboard-fill display-1 opacity-50"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<div class="row g-4">

    <div class="col-lg-4">

        <div class="card border-0 shadow dashboard-card h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div>

                        <small class="text-muted">

                            Total Mahasiswa

                        </small>

                        <h1 class="fw-bold text-primary">

                            {{ $jumlahMahasiswa }}

                        </h1>

                    </div>

                    <div class="dashboard-icon bg-primary">

                        <i class="bi bi-people-fill"></i>

                    </div>

                </div>

            </div>

            <div class="card-footer bg-transparent border-0">

                <a href="{{ route('mahasiswa.index') }}"
                    class="text-decoration-none">

                    Lihat Detail →

                </a>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card border-0 shadow dashboard-card h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div>

                        <small class="text-muted">

                            Total Nilai

                        </small>

                        <h1 class="fw-bold text-success">

                            {{ $jumlahNilai }}

                        </h1>

                    </div>

                    <div class="dashboard-icon bg-success">

                        <i class="bi bi-journal-check"></i>

                    </div>

                </div>

            </div>

            <div class="card-footer bg-transparent border-0">

                <a href="{{ route('nilai.index') }}"
                    class="text-decoration-none">

                    Lihat Detail →

                </a>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card border-0 shadow dashboard-card h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div>

                        <small class="text-muted">

                            Total User

                        </small>

                        <h1 class="fw-bold text-warning">

                            {{ $jumlahUser }}

                        </h1>

                    </div>

                    <div class="dashboard-icon bg-warning">

                        <i class="bi bi-person-circle"></i>

                    </div>

                </div>

            </div>

            <div class="card-footer bg-transparent border-0">

                <a href="{{ route('profile') }}"
                    class="text-decoration-none">

                    Lihat Profil →

                </a>

            </div>

        </div>

    </div>

</div>


<div class="row mt-4">

    <div class="col-lg-8">

        <div class="card border-0 shadow">

            <div class="card-header bg-white">

                <h5 class="mb-0">

                    <i class="bi bi-lightning-charge-fill text-warning me-2"></i>

                    Menu Cepat

                </h5>

            </div>

            <div class="card-body">

                <div class="row text-center">

                    <div class="col-md-4">

                        <a href="{{ route('mahasiswa.index') }}"
                            class="btn btn-outline-primary w-100 py-3">

                            <i class="bi bi-people-fill fs-2"></i>

                            <br>

                            Mahasiswa

                        </a>

                    </div>

                    <div class="col-md-4">

                        <a href="{{ route('nilai.index') }}"
                            class="btn btn-outline-success w-100 py-3">

                            <i class="bi bi-journal-check fs-2"></i>

                            <br>

                            Nilai

                        </a>

                    </div>

                    <div class="col-md-4">

                        <a href="{{ route('profile') }}"
                            class="btn btn-outline-warning w-100 py-3">

                            <i class="bi bi-person-circle fs-2"></i>

                            <br>

                            Profil

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card border-0 shadow h-100">

            <div class="card-header bg-white">

                <h5 class="mb-0">

                    <i class="bi bi-info-circle-fill text-primary me-2"></i>

                    Informasi Sistem

                </h5>

            </div>

            <div class="card-body">

                <table class="table table-borderless mb-0">

                    <tr>

                        <td>Framework</td>

                        <td>Laravel 12</td>

                    </tr>

                    <tr>

                        <td>Database</td>

                        <td>MySQL</td>

                    </tr>

                    <tr>

                        <td>Frontend</td>

                        <td>Bootstrap 5</td>

                    </tr>

                    <tr>

                        <td>Status</td>

                        <td>

                            <span class="badge bg-success">

                                Online

                            </span>

                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>

@push('scripts')

<script src="{{ asset('assets/js/dashboard.js') }}"></script>

@endpush

@endsection
