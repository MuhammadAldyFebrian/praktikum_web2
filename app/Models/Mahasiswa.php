<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';

    protected $fillable = [

        'nim',

        'nama',

        'jenis_kelamin',

        'tempat_lahir',

        'tanggal_lahir',

        'alamat',

        'jurusan_id',

    ];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }
}
