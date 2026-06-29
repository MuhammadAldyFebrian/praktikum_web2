@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')

<div class="card shadow border-0">

    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

        <h4 class="mb-0">

            <i class="bi bi-people-fill me-2"></i>

            Data Mahasiswa

        </h4>

        <a href="{{ route('mahasiswa.create') }}" class="btn btn-light">

            <i class="bi bi-plus-circle"></i>

            Tambah Mahasiswa

        </a>

    </div>

    <div class="card-body">

        <div class="row mb-3">

            <div class="col-md-5">

                <form action="{{ route('mahasiswa.index') }}" method="GET">

                    <div class="input-group">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari NIM / Nama..."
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

                        <th>Jenis Kelamin</th>

                        <th>Jurusan</th>

                        <th width="200">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($mahasiswa as $item)

                    <tr>

                        <td class="text-center">

                            {{ $loop->iteration + ($mahasiswa->firstItem()-1) }}

                        </td>

                        <td>{{ $item->nim }}</td>

                        <td>{{ $item->nama }}</td>

                        <td class="text-center">

                            @if($item->jenis_kelamin=='Laki-laki')

                                <span class="badge bg-primary">

                                    Laki-laki

                                </span>

                            @else

                                <span class="badge bg-danger">

                                    Perempuan

                                </span>

                            @endif

                        </td>

                        <td>{{ optional($item->jurusan)->nama_jurusan }}</td>

                        <td class="text-center">

                            <a
                                href="{{ route('mahasiswa.show',$item->id) }}"
                                class="btn btn-info btn-sm">

                                Detail

                            </a>

                            <a
                                href="{{ route('mahasiswa.edit',$item->id) }}"
                                class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <form
                                action="{{ route('mahasiswa.destroy',$item->id) }}"
                                method="POST"
                                class="d-inline delete-form">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6" class="text-center py-5">

                            <h5 class="text-muted">

                                Belum ada data mahasiswa.

                            </h5>

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">

            {{ $mahasiswa->links() }}

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script src="{{ asset('assets/js/mahasiswa.js') }}"></script>

@endpush
