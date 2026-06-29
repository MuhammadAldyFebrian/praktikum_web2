<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Menampilkan data mahasiswa
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $mahasiswa = Mahasiswa::with('jurusan')
            ->when($search, function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('nim', 'like', "%{$search}%")
                      ->orWhere('nama', 'like', "%{$search}%")
                      ->orWhereHas('jurusan', function ($jurusan) use ($search) {

                          $jurusan->where('nama_jurusan', 'like', "%{$search}%");

                      });

                });

            })
            ->orderBy('nama')
            ->paginate(10);

        return view('mahasiswa.index', compact(
            'mahasiswa',
            'search'
        ));
    }

    /**
     * Form tambah mahasiswa
     */
    public function create()
    {
        $jurusan = Jurusan::orderBy('nama_jurusan')->get();

        return view('mahasiswa.create', compact('jurusan'));
    }

    /**
     * Simpan mahasiswa
     */
    public function store(Request $request)
    {
        $request->validate([

            'nim'             => 'required|unique:mahasiswa,nim',
            'nama'            => 'required|min:3|max:100',
            'jenis_kelamin'   => 'required',
            'tempat_lahir'    => 'required',
            'tanggal_lahir'   => 'required|date',
            'alamat'          => 'required',
            'jurusan_id'      => 'required|exists:jurusan,id',

        ], [

            'nim.required'             => 'NIM wajib diisi.',
            'nim.unique'               => 'NIM sudah digunakan.',
            'nama.required'            => 'Nama wajib diisi.',
            'jenis_kelamin.required'   => 'Jenis kelamin wajib dipilih.',
            'tempat_lahir.required'    => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required'   => 'Tanggal lahir wajib diisi.',
            'alamat.required'          => 'Alamat wajib diisi.',
            'jurusan_id.required'      => 'Jurusan wajib dipilih.',
            'jurusan_id.exists'        => 'Jurusan tidak ditemukan.',

        ]);

        Mahasiswa::create([

            'nim'             => $request->nim,
            'nama'            => $request->nama,
            'jenis_kelamin'   => $request->jenis_kelamin,
            'tempat_lahir'    => $request->tempat_lahir,
            'tanggal_lahir'   => $request->tanggal_lahir,
            'alamat'          => $request->alamat,
            'jurusan_id'      => $request->jurusan_id,

        ]);

        return redirect()
                ->route('mahasiswa.index')
                ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    /**
     * Detail mahasiswa
     */
    public function show(string $id)
    {
        $mahasiswa = Mahasiswa::with('jurusan')->findOrFail($id);

        return view('mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * Form edit mahasiswa
     */
    public function edit(string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $jurusan = Jurusan::orderBy('nama_jurusan')->get();

        return view('mahasiswa.edit', compact(
            'mahasiswa',
            'jurusan'
        ));
    }

    /**
     * Update mahasiswa
     */
    public function update(Request $request, string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $request->validate([

            'nim'             => 'required|unique:mahasiswa,nim,' . $mahasiswa->id,
            'nama'            => 'required|min:3|max:100',
            'jenis_kelamin'   => 'required',
            'tempat_lahir'    => 'required',
            'tanggal_lahir'   => 'required|date',
            'alamat'          => 'required',
            'jurusan_id'      => 'required|exists:jurusan,id',

        ], [

            'nim.required'             => 'NIM wajib diisi.',
            'nim.unique'               => 'NIM sudah digunakan.',
            'nama.required'            => 'Nama wajib diisi.',
            'jenis_kelamin.required'   => 'Jenis kelamin wajib dipilih.',
            'tempat_lahir.required'    => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required'   => 'Tanggal lahir wajib diisi.',
            'alamat.required'          => 'Alamat wajib diisi.',
            'jurusan_id.required'      => 'Jurusan wajib dipilih.',
            'jurusan_id.exists'        => 'Jurusan tidak ditemukan.',

        ]);

        $mahasiswa->update([

            'nim'             => $request->nim,
            'nama'            => $request->nama,
            'jenis_kelamin'   => $request->jenis_kelamin,
            'tempat_lahir'    => $request->tempat_lahir,
            'tanggal_lahir'   => $request->tanggal_lahir,
            'alamat'          => $request->alamat,
            'jurusan_id'      => $request->jurusan_id,

        ]);

        return redirect()
                ->route('mahasiswa.index')
                ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    /**
     * Hapus mahasiswa
     */
    public function destroy(string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $mahasiswa->delete();

        return redirect()
                ->route('mahasiswa.index')
                ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
