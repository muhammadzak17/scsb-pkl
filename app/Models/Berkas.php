<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berkas extends Model
{
    protected $fillable = [
        'nomor_berkas',
        'nama_berkas',
        'nama_pemilik',
        'jenis_akta',
        'status',
    ];
}
