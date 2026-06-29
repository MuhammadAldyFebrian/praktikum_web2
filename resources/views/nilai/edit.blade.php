@extends('layouts.app')

@section('title', 'Edit Nilai')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card shadow border-0">

            <div class="card-header bg-warning">

                <h4 class="mb-0">
                    <i class="bi bi-pencil-square me-2"></i>
                    Edit Data Nilai
                </h4>

            </div>

            <div class="card-body">

                <form action="{{ route('nilai.update',$nilai->id) }}" method="POST">

                    @csrf
                    @method('PUT')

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
                                    {{ old('mahasiswa_id',$nilai->mahasiswa_id)==$item->id?'selected':'' }}>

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
                            data-selected="{{ $nilai->mata_kuliah_id }}"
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
                            value="{{ old('nilai',$nilai->nilai) }}"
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
                            value="{{ $nilai->klasifikasi }}"
                            readonly>

                    </div>

                    <div class="d-flex justify-content-between">

                        <a href="{{ route('nilai.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left-circle me-1"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-circle me-1"></i>
                            Update Data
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
