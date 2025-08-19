<?php

namespace App\Models;

use CodeIgniter\Model;

class M_instansi extends Model
{
    protected $table = 'instansi';
    protected $primaryKey = 'id_instansi';
    protected $allowedFields = ['nama_instansi', 'jenis_instansi', 'telepon', 
    'lokasi', 'jam_operasional', 'status', 'longitude', 'latitude'];
}
