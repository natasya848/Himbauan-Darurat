<?php

namespace App\Models;

use CodeIgniter\Model;

class M_wilayah extends Model
{
    protected $table = 'wilayah';

    public function getAllProvinsi()
    {
        return $this->db->table($this->table)
                        ->select('provinsi_id, provinsi')
                        ->groupBy('provinsi_id, provinsi')
                        ->get()
                        ->getResultArray();
    }

    public function getKabupatenByProvinsi($provinsi_id)
    {
        return $this->db->table($this->table)
                        ->select('kabupaten_id, kabupaten')
                        ->where('provinsi_id', $provinsi_id)
                        ->get()
                        ->getResultArray();
    }
}
