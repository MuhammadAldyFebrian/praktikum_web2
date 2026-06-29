@extends('layouts.app')

@section('title', 'Tambah Nilai')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card shadow border-0">

            <div class="card-header bg-success text-white">

                <h4 class="mb-0">
                    <i class="bi bi-plus-circle me-2"></i>
                    Tambah Data Nilai
                </h4>

            </div>

            <div class="card-body">

                <form action="{{ route('nilai.store') }}" method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">Mahasiswa</label>

                        <select
                            name="mahasiswa_id"
                            class="form-select @error('mahasiswa_id') is-invalid @enderror">

                            <option value="">-- Pilih Mahasiswa --</option>

                            @foreach($mahasiswa as $item)

                                <option
                                    value="{{ $item->id }}"
                                    data-jurusan="{{ $item->jurusan_id }}"
                                    {{ old('mahasiswa_id') == $item->id ? 'selected' : '' }}>

                                    {{ $item->nim }} - {{ $item->nama }}

                                </option>

                            @endforeach

                        </select>

                        @error('mahasiswa_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Mata Kuliah</label>

                        <select
                            name="mata_kuliah_id"
                            class="form-select @error('mata_kuliah_id') is-invalid @enderror">

                            <option value="">-- Pilih Mata Kuliah --</option>

                        </select>

                        @error('mata_kuliah_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Nilai</label>

                        <input
                            type="number"
                            id="nilai"
                            name="nilai"
                            min="0"
                            max="100"
                            value="{{ old('nilai') }}"
                            class="form-control @error('nilai') is-invalid @enderror">

                        @error('nilai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="mb-4">

                        <label class="form-label">Klasifikasi</label>

                        <input
                            type="text"
                            id="klasifikasi"
                            class="form-control"
                            readonly>

                    </div>

                    <div class="d-flex justify-content-between">

                        <a href="{{ route('nilai.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left-circle me-1"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save me-1"></i>
                            Simpan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('assets/js/nilai.js') }}"></script>
@endpush
