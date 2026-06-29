<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    /**
     * Menampilkan daftar nilai
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $nilai = Nilai::with([
                'mahasiswa',
                'mataKuliah'
            ])
            ->when($search, function ($query) use ($search) {

                $query->whereHas('mahasiswa', function ($q) use ($search) {

                    $q->where('nim', 'like', "%{$search}%")
                      ->orWhere('nama', 'like', "%{$search}%");

                })
                ->orWhereHas('mataKuliah', function ($q) use ($search) {

                    $q->where('nama_mata_kuliah', 'like', "%{$search}%");

                });

            })
            ->latest()
            ->paginate(10);

        return view('nilai.index', compact(
            'nilai',
            'search'
        ));
    }

    /**
     * Form tambah nilai
     */
    public function create()
    {
        $mahasiswa = Mahasiswa::orderBy('nama')->get();

        $mataKuliah = MataKuliah::orderBy('nama_mata_kuliah')->get();

        return view('nilai.create', compact(
            'mahasiswa',
            'mataKuliah'
        ));
    }

    /**
     * Simpan nilai
     */
    public function store(Request $request)
    {
        $request->validate([

            'mahasiswa_id'    => 'required|exists:mahasiswa,id',

            'mata_kuliah_id'  => 'required|exists:mata_kuliah,id',

            'nilai'           => 'required|numeric|min:0|max:100',

        ], [

            'mahasiswa_id.required'   => 'Mahasiswa wajib dipilih.',

            'mata_kuliah_id.required' => 'Mata kuliah wajib dipilih.',

            'nilai.required'          => 'Nilai wajib diisi.',

            'nilai.numeric'           => 'Nilai harus berupa angka.',

            'nilai.max'               => 'Nilai maksimal 100.',

        ]);

        Nilai::create([

            'mahasiswa_id'    => $request->mahasiswa_id,

            'mata_kuliah_id'  => $request->mata_kuliah_id,

            'nilai'           => $request->nilai,

        ]);

        return redirect()
                ->route('nilai.index')
                ->with('success', 'Data nilai berhasil ditambahkan.');
    }

    /**
     * Detail nilai
     */
    public function show(string $id)
    {
        $nilai = Nilai::with([
                    'mahasiswa.jurusan',
                    'mataKuliah'
                ])->findOrFail($id);

        return view('nilai.show', compact('nilai'));
    }

    /**
     * Form edit nilai
     */
    public function edit(string $id)
    {
    $nilai = Nilai::findOrFail($id);

    $mahasiswa = Mahasiswa::orderBy('nama')->get();

    $mataKuliah = MataKuliah::orderBy('nama_mata_kuliah')->get();

    return view('nilai.edit', compact(
        'nilai',
        'mahasiswa',
        'mataKuliah'
     ));
    }

    /**
     * Update nilai
     */
    public function update(Request $request, string $id)
    {
    $request->validate([

        'mahasiswa_id' => 'required|exists:mahasiswa,id',

        'mata_kuliah_id' => 'required|exists:mata_kuliah,id',

        'nilai' => 'required|numeric|min:0|max:100',

    ]);

    $nilai = Nilai::findOrFail($id);

    $nilai->update([

        'mahasiswa_id' => $request->mahasiswa_id,

        'mata_kuliah_id' => $request->mata_kuliah_id,

        'nilai' => $request->nilai,

    ]);

    return redirect()
            ->route('nilai.index')
            ->with('success','Data nilai berhasil diperbarui.');
    }

    /**
     * Hapus nilai
     */
    public function destroy(string $id)
    {
    $nilai = Nilai::findOrFail($id);

    $nilai->delete();

    return redirect()
            ->route('nilai.index')
            ->with('success','Data nilai berhasil dihapus.');
    }

    public function getMataKuliah(string $jurusan)
    {
        return MataKuliah::where('jurusan_id', $jurusan)
            ->orderBy('nama_mata_kuliah')
            ->get();
    }

}
