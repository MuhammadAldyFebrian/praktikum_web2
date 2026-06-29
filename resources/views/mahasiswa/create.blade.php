@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')

<div class="card shadow border-0">

    <div class="card-header bg-success text-white">

        <h4 class="mb-0">

            Tambah Mahasiswa

        </h4>

    </div>

    <div class="card-body">

        <form action="{{ route('mahasiswa.store') }}" method="POST">

            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        NIM

                    </label>

                    <input
                        type="text"
                        name="nim"
                        class="form-control"
                        value="{{ old('nim') }}">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Nama

                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        value="{{ old('nama') }}">

                </div>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Jenis Kelamin

                    </label>

                    <select
                        name="jenis_kelamin"
                        class="form-select">

                        <option value="">-- Pilih --</option>

                        <option value="Laki-laki">

                            Laki-laki

                        </option>

                        <option value="Perempuan">

                            Perempuan

                        </option>

                    </select>

                </div>

                <div class="mb-3">

    <label class="form-label">

        Jurusan

    </label>

            <select
                name="jurusan_id"
                class="form-select @error('jurusan_id') is-invalid @enderror">

                <option value="">

                    -- Pilih Jurusan --

                </option>

                @foreach($jurusan as $item)

                    <option
                        value="{{ $item->id }}"
                        {{ old('jurusan_id')==$item->id ? 'selected':'' }}>

                        {{ $item->nama_jurusan }}

                    </option>

                @endforeach

            </select>

            @error('jurusan_id')

                <div class="invalid-feedback">

                    {{ $message }}

                </div>

            @enderror

        </div>


            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Tempat Lahir

                    </label>

                    <input
                        type="text"
                        name="tempat_lahir"
                        class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Tanggal Lahir

                    </label>

                    <input
                        type="date"
                        name="tanggal_lahir"
                        class="form-control">

                </div>

            </div>

            <div class="mb-4">

                <label class="form-label">

                    Alamat

                </label>

                <textarea
                    name="alamat"
                    rows="4"
                    class="form-control"></textarea>

            </div>

            <div class="d-flex gap-2">

                <button
                    type="submit"
                    class="btn btn-success">

                    Simpan

                </button>

                <a
                    href="{{ route('mahasiswa.index') }}"
                    class="btn btn-secondary">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

@endsection
