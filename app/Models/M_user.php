<?php

namespace App\Models;

use CodeIgniter\Model;

class M_user extends Model
{
    protected $table            = 'user';
    protected $primaryKey       = 'id_user';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array'; 
    protected $useSoftDeletes   = false; 

    protected $allowedFields    = ['foto', 'email', 'nama', 'password', 'role', 'nomor',
        'lokasi_lat', 'lokasi_lng', 'created_at', 'status_delete', 'alamat_lengkap', 'updated_at',
        'provinsi_id', 'kabupaten_id', 'status_aktif', 'kode_aktivasi', 'waktu_kode'
    ];

    protected $useTimestamps = true; 
    protected $createdField  = 'created_at';

    public function getUserById($id)
    {
        return $this->db->table('user')
                        ->where('id_user', $id)
                        ->get()
                        ->getRow(); 
    }

    public function getUserByIdWithWilayah($id_user)
    {
        return $this->db->table('user')
            ->select('user.*, wilayah.provinsi, wilayah.kabupaten')
            ->join('wilayah', 'wilayah.provinsi_id = user.provinsi_id AND wilayah.kabupaten_id = user.kabupaten_id', 'left')
            ->where('user.id_user', $id_user)
            ->get()
            ->getRowArray();
    }
}
