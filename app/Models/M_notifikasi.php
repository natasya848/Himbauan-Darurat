<?php

namespace App\Models;

use CodeIgniter\Model;

class M_notifikasi extends Model
{
    protected $table = 'notifikasi';
    protected $primaryKey = 'id_notif';
    protected $allowedFields = ['id_laporan', 'pesan', 'dikirim_pada', 'id_user', 'provinsi_id', 
        'kabupaten_id', 'dikirim_oleh', 'judul'
    ];

   public function getNotifByUserOrRegion($id_user, $provinsi_id, $kabupaten_id)
    {
        return $this->groupStart()
                        ->where('id_user', $id_user)
                        ->orGroupStart()
                            ->where('id_user', null)
                            ->where('provinsi_id', $provinsi_id)
                            ->where('kabupaten_id', $kabupaten_id)
                        ->groupEnd()
                    ->groupEnd()
                    ->orderBy('dikirim_pada', 'DESC')
                    ->findAll();
    }

}
