@extends('layouts.app')

@section('title','Data Nilai')

@section('content')

<div class="card shadow border-0">

    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

        <h4 class="mb-0">

            <i class="bi bi-journal-check me-2"></i>

            Data Nilai

        </h4>

        <a
            href="{{ route('nilai.create') }}"
            class="btn btn-light">

            <i class="bi bi-plus-circle"></i>

            Tambah Nilai

        </a>

    </div>

    <div class="card-body">

        <div class="row mb-3">

            <div class="col-md-5">

                <form
                    action="{{ route('nilai.index') }}"
                    method="GET">

                    <div class="input-group">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari NIM / Nama / Mata Kuliah..."
                            value="{{ request('search') }}">

                        <button class="btn btn-primary">

                            <i class="bi bi-search"></i>

                        </button>

                    </div>

                </form>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-primary text-center">

                    <tr>

                        <th width="60">No</th>

                        <th>NIM</th>

                        <th>Nama</th>

                        <th>Mata Kuliah</th>

                        <th width="90">Nilai</th>

                        <th width="120">Klasifikasi</th>

                        <th width="210">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($nilai as $item)

                    <tr>

                        <td class="text-center">

                            {{ $loop->iteration + ($nilai->firstItem()-1) }}

                        </td>

                        <td>

                            {{ $item->mahasiswa->nim }}

                        </td>

                        <td>

                            {{ $item->mahasiswa->nama }}

                        </td>

                        <td>

                            {{ $item->mataKuliah->nama_mata_kuliah }}

                        </td>

                        <td class="text-center">

                            {{ $item->nilai }}

                        </td>

                        <td class="text-center">

                            @php

                                $badge = match($item->klasifikasi){

                                    'A' => 'success',
                                    'B' => 'primary',
                                    'C' => 'warning',
                                    'D' => 'danger',
                                    default => 'dark'

                                };

                            @endphp

                            <span class="badge bg-{{ $badge }}">

                                {{ $item->klasifikasi }}

                            </span>

                        </td>

                        <td class="text-center">

                            <a
                                href="{{ route('nilai.show',$item->id) }}"
                                class="btn btn-info btn-sm">

                                Detail

                            </a>

                            <a
                                href="{{ route('nilai.edit',$item->id) }}"
                                class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <form
                                action="{{ route('nilai.destroy', $item->id) }}"
                                method="POST"
                                class="d-inline delete-form">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm">

                                    <i class="bi bi-trash"></i>

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7" class="text-center py-5">

                            <h5 class="text-muted">

                                Belum ada data nilai.

                            </h5>

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">

            {{ $nilai->links() }}

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script src="{{ asset('assets/js/nilai.js') }}"></script>

@endpush
