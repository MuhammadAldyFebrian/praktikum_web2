@extends('layouts.app')

@section('title', 'Profile')

@section('content')

<div class="container">

    @include('profile.card')

    @include('profile.form')

    @include('profile.password')

</div>

@endsection

@push('scripts')

<script src="{{ asset('assets/js/profile.js') }}"></script>

@endpush
