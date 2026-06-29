<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Nilai;
use App\Models\Mahasiswa;

class HomeController extends Controller
{
    public function index()
    {
        $jumlahMahasiswa = Mahasiswa::count();

        $jumlahNilai = Nilai::count();

        $jumlahUser = User::count();

        return view('home', compact(
            'jumlahMahasiswa',
            'jumlahNilai',
            'jumlahUser'
        ));
    }
}
