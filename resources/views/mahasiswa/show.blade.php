@extends('layouts.app')

@section('title','Detail Mahasiswa')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card shadow border-0">

            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

                <h4 class="mb-0">

                    Detail Mahasiswa

                </h4>

                <div>

                    <a
                        href="{{ route('mahasiswa.edit',$mahasiswa->id) }}"
                        class="btn btn-warning">

                        Edit

                    </a>

                    <a
                        href="{{ route('mahasiswa.index') }}"
                        class="btn btn-light">

                        Kembali

                    </a>

                </div>

            </div>

            <div class="card-body">

                <table class="table table-borderless">

                    <tr>

                        <th width="220">NIM</th>

                        <td>{{ $mahasiswa->nim }}</td>

                    </tr>

                    <tr>

                        <th>Nama</th>

                        <td>{{ $mahasiswa->nama }}</td>

                    </tr>

                    <tr>

                        <th>Jenis Kelamin</th>

                        <td>

                            @if($mahasiswa->jenis_kelamin=='Laki-laki')

                                <span class="badge bg-primary">

                                    Laki-laki

                                </span>

                            @else

                                <span class="badge bg-danger">

                                    Perempuan

                                </span>

                            @endif

                        </td>

                    </tr>

                    <tr>

                        <th width="220">

                            Tempat, Tanggal Lahir

                        </th>

                        <td>

                            {{ $mahasiswa->tempat_lahir }},
                            {{ \Carbon\Carbon::parse($mahasiswa->tanggal_lahir)->translatedFormat('d F Y') }}

                        </td>

                    </tr>

                    <tr>

                        <th>Jurusan</th>

                        <td>{{ $mahasiswa->jurusan->nama_jurusan ?? '-' }}</td>

                    </tr>

                    <tr>

                        <th>Alamat</th>

                        <td>{{ $mahasiswa->alamat }}</td>

                    </tr>

                </table>

                <hr>

            </div>

        </div>

    </div>

</div>

@endsection
