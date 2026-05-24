<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inovasi extends Model
{
    protected $fillable = [
        'user_id',
        'judul',
        'kategori',
        'bidang_lomba',
        'deskripsi',
        'nama_inovator',
        'no_hp_inovator',
        'instansi',
        'dokumen',
        'foto',
        'video',
        'status',
        'kategori_peserta',
        'nama_inovasi',
        'kelurahan',
        'kecamatan',
        'alamat',
        'kategori_pan',
        'asal_instansi',
        'deskripsi_singkat',
        'file_proposal',
        'file_dokumentasi',
    ];
}
