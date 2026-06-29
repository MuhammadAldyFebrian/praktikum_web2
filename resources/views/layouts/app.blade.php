<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>@yield('title','Praktikum Web 2')</title>

    <link rel="stylesheet"
          href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">

    <link rel="stylesheet"
          href="{{ asset('assets/css/style.css') }}">

</head>

<body class="bg-body-tertiary">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">

<div class="container">

<a class="navbar-brand fw-bold"
href="{{ route('home') }}">

Praktikum Web 2

</a>

<button
class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbarNav">

<span class="navbar-toggler-icon"></span>

</button>

<div
class="collapse navbar-collapse"
id="navbarNav">

<ul class="navbar-nav me-auto">

@if(Auth::check())

<li class="nav-item">

<a class="nav-link"
href="{{ route('home') }}">

Dashboard

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="{{ route('mahasiswa.index') }}">

Mahasiswa

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="{{ route('nilai.index') }}">

Nilai

</a>

</li>

@endif

</ul>

<ul class="navbar-nav">

@if(Auth::check())

<li class="nav-item dropdown">

<a
class="nav-link dropdown-toggle"
href="#"
role="button"
data-bs-toggle="dropdown">

{{ Auth::user()->name }}

</a>

<ul class="dropdown-menu dropdown-menu-end">

<li>

<a class="dropdown-item"
href="{{ route('profile') }}">

Profile

</a>

</li>

<li>

<hr class="dropdown-divider">

</li>

<li>

<form action="{{ route('logout') }}"
method="POST">

@csrf

<button
class="dropdown-item text-danger">

Logout

</button>

</form>

</li>

</ul>

</li>

@endif

</ul>

</div>

</div>

</nav>

<div class="container py-4">

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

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

<script src="{{ asset('assets/js/script.js') }}"></script>

</body>

</html>
