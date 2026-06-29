@extends('layouts.app')

@section('title','Edit Mahasiswa')

@section('content')

<div class="card shadow border-0">

    <div class="card-header bg-warning">

        <h4 class="mb-0">

            Edit Mahasiswa

        </h4>

    </div>

    <div class="card-body">

        <form
            action="{{ route('mahasiswa.update',$mahasiswa->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label>NIM</label>

                    <input
                        type="text"
                        name="nim"
                        class="form-control @error('nim') is-invalid @enderror"
                        value="{{ old('nim',$mahasiswa->nim) }}">

                    @error('nim')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                    @enderror

                </div>

                <div class="col-md-6 mb-3">

                    <label>Nama</label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control @error('nama') is-invalid @enderror"
                        value="{{ old('nama',$mahasiswa->nama) }}">

                    @error('nama')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                    @enderror

                </div>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label>Jenis Kelamin</label>

                    <select
                        name="jenis_kelamin"
                        class="form-select">

                        <option value="Laki-laki"
                            {{ $mahasiswa->jenis_kelamin=='Laki-laki' ? 'selected' : '' }}>

                            Laki-laki

                        </option>

                        <option value="Perempuan"
                            {{ $mahasiswa->jenis_kelamin=='Perempuan' ? 'selected' : '' }}>

                            Perempuan

                        </option>

                    </select>

                </div>

                <div class="mb-3">

                <label>

                    Jurusan

                </label>

                <select
                    name="jurusan_id"
                    class="form-select">

                    @foreach($jurusan as $item)

                        <option
                            value="{{ $item->id }}"
                            {{ $mahasiswa->jurusan_id==$item->id ? 'selected':'' }}>

                            {{ $item->nama_jurusan }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label>Tempat Lahir</label>

                    <input
                        type="text"
                        name="tempat_lahir"
                        class="form-control"
                        value="{{ old('tempat_lahir',$mahasiswa->tempat_lahir) }}">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Tanggal Lahir</label>

                    <input
                        type="date"
                        name="tanggal_lahir"
                        class="form-control"
                        value="{{ old('tanggal_lahir',$mahasiswa->tanggal_lahir) }}">

                </div>

            </div>

            <div class="mb-4">

                <label>Alamat</label>

                <textarea
                    name="alamat"
                    rows="4"
                    class="form-control">{{ old('alamat',$mahasiswa->alamat) }}</textarea>

            </div>

            <button
                class="btn btn-warning">

                Update

            </button>

            <a
                href="{{ route('mahasiswa.index') }}"
                class="btn btn-secondary">

                Batal

            </a>

        </form>

    </div>

</div>

@endsection
