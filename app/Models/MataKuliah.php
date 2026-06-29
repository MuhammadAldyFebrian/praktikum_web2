<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MataKuliah extends Model
{
    use HasFactory;

    protected $table = 'mata_kuliah';

    protected $fillable = [
        'kode_mk',
        'nama_mata_kuliah',
        'sks',
    ];

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }
}
