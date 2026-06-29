@extends('layouts.app')

@section('title','Detail Nilai')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card shadow border-0">

            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">

                <h4 class="mb-0">

                    <i class="bi bi-eye-fill me-2"></i>

                    Detail Nilai

                </h4>

                <div>

                    <a
                        href="{{ route('nilai.edit',$nilai->id) }}"
                        class="btn btn-warning">

                        Edit

                    </a>

                    <a
                        href="{{ route('nilai.index') }}"
                        class="btn btn-light">

                        Kembali

                    </a>

                </div>


            </div>

            <div class="card-body">

                <table class="table table-borderless">

                    <tr>

                        <th width="220">NIM</th>

                        <td>{{ $nilai->mahasiswa->nim }}</td>

                    </tr>

                    <tr>

                        <th>Nama Mahasiswa</th>

                        <td>{{ $nilai->mahasiswa->nama }}</td>

                    </tr>

                    <tr>

                        <th>Jurusan</th>

                        <td>{{ $nilai->mahasiswa->jurusan->nama_jurusan }}</td>

                    </tr>

                    <tr>

                        <th>Kode Mata Kuliah</th>

                        <td>{{ $nilai->mataKuliah->kode_mk }}</td>

                    </tr>

                    <tr>

                        <th>Mata Kuliah</th>

                        <td>{{ $nilai->mataKuliah->nama_mata_kuliah }}</td>

                    </tr>

                    <tr>

                        <th>SKS</th>

                        <td>{{ $nilai->mataKuliah->sks }}</td>

                    </tr>

                    <tr>

                        <th>Nilai</th>

                        <td>

                            <span class="badge bg-primary">

                                {{ $nilai->nilai }}

                            </span>

                        </td>

                    </tr>

                    <tr>

                        <th>Klasifikasi</th>

                        <td>

                            @php

                                $badge = match($nilai->klasifikasi){

                                    'A' => 'success',

                                    'B' => 'primary',

                                    'C' => 'warning',

                                    'D' => 'danger',

                                    default => 'dark'

                                };

                            @endphp

                            <span class="badge bg-{{ $badge }}">

                                {{ $nilai->klasifikasi }}

                            </span>

                        </td>

                    </tr>

                </table>

                <hr>

            </div>

        </div>

    </div>

</div>

@endsection
