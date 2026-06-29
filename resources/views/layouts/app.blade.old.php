<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Praktikum Web 2')</title>

    <link rel="stylesheet"
          href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet"
          href="{{ asset('assets/icons/bootstrap-icons.css') }}">

    <link rel="stylesheet"
          href="{{ asset('assets/vendor/sweetalert2/sweetalert2.css') }}">

    <link rel="stylesheet"
          href="{{ asset('assets/css/style.css') }}">

</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">

    <div class="container">

        <a class="navbar-brand fw-bold"
           href="{{ Auth::check() ? route('home') : route('login') }}">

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

                    <a class="nav-link"
                       href="{{ route('home') }}">

                        Dashboard

                    </a>

                </li>

            </ul>

            <ul class="navbar-nav">

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       href="#"
                       role="button"
                       data-bs-toggle="dropdown">

                        {{ Auth::user()->name }}

                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">

                        <li>

                            <form action="{{ route('logout') }}"
                                  method="POST">

                                @csrf

                                <button type="submit"
                                        class="dropdown-item text-danger">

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

    document.addEventListener('DOMContentLoaded', function () {

        showSuccess("{{ session('success') }}");

    });

    </script>

    @endif

    @if(session('error'))

    <script>

    document.addEventListener('DOMContentLoaded', function () {

        showError("{{ session('error') }}");

    });

    </script>

    @endif


    @if(session('error'))

    <div
        id="error-alert"
        class="alert alert-danger alert-dismissible fade show shadow-sm border-0">

        <i class="bi bi-x-circle-fill me-2"></i>

        {{ session('error') }}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert">

        </button>

    </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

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
