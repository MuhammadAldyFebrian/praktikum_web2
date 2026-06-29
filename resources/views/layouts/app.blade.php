<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title','Praktikum Web 2')</title>

    {{-- Bootstrap --}}
    <link rel="stylesheet"
          href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="{{ asset('assets/icons/bootstrap-icons.css') }}">

    {{-- SweetAlert2 --}}
    <link rel="stylesheet"
          href="{{ asset('assets/vendor/sweetalert2/sweetalert2.css') }}">

    {{-- Custom CSS --}}
    <link rel="stylesheet"
          href="{{ asset('assets/css/style.css') }}">

</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">

    <div class="container">

        <a class="navbar-brand fw-bold"
           href="{{ route('home') }}">

            <i class="bi bi-mortarboard-fill me-2"></i>

            Praktikum Web 2

        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse"
             id="navbarNav">

            @auth

            <ul class="navbar-nav me-auto">

                <li class="nav-item">

                    <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}"
                       href="{{ route('home') }}">

                        <i class="bi bi-house-door me-1"></i>

                        Dashboard

                    </a>

                </li>

                <li class="nav-item">

                    <a  class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}"
                        href="{{ route('mahasiswa.index') }}">

                        <i class="bi bi-people me-1"></i>

                        Mahasiswa

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link {{ request()->routeIs('nilai.*') ? 'active fw-bold' : '' }}"
                       href="{{ route('nilai.index') }}">

                        <i class="bi bi-journal-check me-1"></i>

                        Nilai

                    </a>

                </li>

            </ul>

            <ul class="navbar-nav">

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle d-flex align-items-center"
                       href="#"
                       role="button"
                       data-bs-toggle="dropdown">

                        @if(Auth::user()->photo)

                            <img
                                src="{{ asset('storage/profile/'.Auth::user()->photo) }}"
                                width="36"
                                height="36"
                                class="rounded-circle border border-2 border-white me-2"
                                style="object-fit:cover;">

                        @else

                            <img
                                src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=ffffff&color=0d6efd&size=64"
                                width="36"
                                height="36"
                                class="rounded-circle border border-2 border-white me-2">

                        @endif

                        {{ Auth::user()->name }}

                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow">

                        <li>

                            <h6 class="dropdown-header">

                                {{ Auth::user()->email }}

                            </h6>

                        </li>

                        <li>

                            <a class="dropdown-item"
                               href="{{ route('profile') }}">

                                <i class="bi bi-person-circle me-2"></i>

                                Profile

                            </a>

                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>

                            <form action="{{ route('logout') }}"
                                  method="POST">

                                @csrf

                                <button
                                    class="dropdown-item text-danger">

                                    <i class="bi bi-box-arrow-right me-2"></i>

                                    Logout

                                </button>

                            </form>

                        </li>

                    </ul>

                </li>

            </ul>

            @endauth

        </div>

    </div>

</nav>

<div class="container py-4">

    @if(session('success'))

    <script>

        document.addEventListener('DOMContentLoaded',function(){

            showSuccess("{{ session('success') }}");

        });

    </script>

    @endif

    @if(session('error'))

    <script>

        document.addEventListener('DOMContentLoaded',function(){

            showError("{{ session('error') }}");

        });

    </script>

    @endif

    @yield('content')

</div>

<script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<script src="{{ asset('assets/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>

<script src="{{ asset('assets/js/app.js') }}"></script>

<script src="{{ asset('assets/js/script.js') }}"></script>

@stack('scripts')

</body>

</html>
