<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\M_notifikasi;
use App\Models\M_user;
use App\Models\M_wilayah;
use App\Models\M_laporan;

class Notifikasi extends BaseController
{
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

   public function index()
    {
        $role = session()->get('role');
        if (!in_array($role, ['Admin', 'Super Admin'])) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }
        
        $notifikasiModel = new M_notifikasi();
        $userModel = new M_user();
        $provinsiModel = new M_wilayah();
        $kabupatenModel = new M_wilayah();
        $laporanModel = new M_laporan();

        $notifikasi = $notifikasiModel->findAll();

        $data = [];

        foreach ($notifikasi as $row) {
            $judul = '-';
            if (!empty($row['id_laporan'])) {
                $laporan = $laporanModel->find($row['id_laporan']);
                $judul = $laporan['judul'] ?? '-';
            } elseif (!empty($row['judul'])) {
                $judul = $row['judul'];
            }

            if (!empty($row['id_user'])) {
                $user = $userModel->find($row['id_user']);
                $tujuan = $user ? $user['nama'] : 'Tidak diketahui';
            } elseif (!empty($row['provinsi_id']) && !empty($row['kabupaten_id'])) {
                $provinsi = $provinsiModel->where('provinsi_id', $row['provinsi_id'])->first();
                $kabupaten = $kabupatenModel->where('kabupaten_id', $row['kabupaten_id'])->first();
                $tujuan = ($kabupaten['kabupaten'] ?? '') . ', ' . ($provinsi['provinsi'] ?? '');
            } else {
                $tujuan = 'Umum / Semua';
            }

            $data[] = [
                'id_notif' => $row['id_notif'],
                'pesan' => $row['pesan'],
                'dikirim_pada' => $row['dikirim_pada'],
                'tujuan' => $tujuan,
                'dikirim_oleh' => session('nama'),
                'laporan_judul' => $judul,
            ];
        }

        echo view('header');
        echo view('menu');
        echo view('notif/v_notif', ['notifikasi' => $data]);
        echo view('footer');
    }

    public function getKabupaten()
    {
        $provinsiId = $this->request->getPost('provinsi_id');
        $kabupaten = $this->db->table('wilayah')
            ->select('kabupaten_id, kabupaten')
            ->where('provinsi_id', $provinsiId)
            ->groupBy('kabupaten_id')
            ->get()
            ->getResult();

        return $this->response->setJSON($kabupaten);

    }

    public function tambah()
    {
        $laporanModel = new M_laporan();
        $userModel = new M_user();
        $provinsiM = new M_wilayah();

        $data_laporan = $laporanModel
            ->whereIn('status', ['Diproses', 'Selesai'])
            ->findAll();

        $user = $userModel->findAll();

        $provinsi = $this->db->table('wilayah')
                ->select('provinsi_id, provinsi')
                ->groupBy('provinsi_id')
                ->get()
                ->getResult();

        $data = [
            'title' => 'Tambah Pesan Himbauan Darurat',
            'laporan' => $data_laporan, 
            'users' => $user,
            'provinsi' => $provinsi,
        ];

        echo view('header');
        echo view('menu');
        echo view('notif/tambah', $data); 
        echo view('footer');
    }

    public function simpan()
    {
        $model = new \App\Models\M_notifikasi();
        $laporanModel = new \App\Models\M_laporan();

        $id_laporan = $this->request->getPost('id_laporan');
        $judul_manual = $this->request->getPost('judul_manual');
        $pesan = $this->request->getPost('pesan');
        $id_user = $this->request->getPost('id_user');
        $provinsi_id = $this->request->getPost('provinsi_id');
        $kabupaten_id = $this->request->getPost('kabupaten_id');

        if ($id_laporan) {
            $laporan = $laporanModel->find($id_laporan);
            $judul = $laporan ? $laporan['judul'] : '';
        } elseif ($judul_manual) {
            $judul = $judul_manual;
        } else {
            return redirect()->back()->with('error', 'Judul atau Laporan harus diisi.');
        }

        $data = [
            'judul' => $judul,
            'pesan' => $pesan,
            'id_user' => $id_user ?: null,
            'id_laporan' => $id_laporan ?: null, 
            'provinsi_id' => $provinsi_id ?: null,
            'kabupaten_id' => $kabupaten_id ?: null,
            'dikirim_pada' => date('Y-m-d H:i:s'),
            'dikirim_oleh' => session('id_user'),
        ];

        $model->insert($data);

        return redirect()->to(base_url('notifikasi'))->with('success', 'Notifikasi berhasil dikirim.');
    }

    public function edit($id)
    {
        $laporanModel = new M_laporan();
        $userModel = new M_user();
        $provinsiM = new M_wilayah();
        $notifModel = new M_notifikasi();

        $notifikasi = $notifModel->find($id);
        if (!$notifikasi) {
            return redirect()->to('notifikasi')->with('error', 'Data notifikasi tidak ditemukan.');
        }

        $data_laporan = $laporanModel
            ->whereIn('status', ['Diproses', 'Selesai'])
            ->findAll();

        $user = $userModel->findAll();

        $provinsi = $this->db->table('wilayah')
            ->select('provinsi_id, provinsi')
            ->groupBy('provinsi_id')
            ->get()
            ->getResult();

        $kabupaten = [];
        if (!empty($notifikasi['provinsi_id'])) {
            $kabupaten = $this->db->table('wilayah')
                ->select('kabupaten_id, kabupaten')
                ->where('provinsi_id', $notifikasi['provinsi_id'])
                ->groupBy('kabupaten_id')
                ->get()
                ->getResult();
        }

        $data = [
            'title'     => 'Edit Pesan Himbauan Darurat',
            'laporan'   => $data_laporan, 
            'users'     => $user,
            'provinsi'  => $provinsi,
            'kabupaten' => $kabupaten,
            'notifikasi'=> $notifikasi,
            'data'      => (object) $notifikasi 
        ];

        echo view('header');
        echo view('menu');
        echo view('notif/edit', $data); 
        echo view('footer');
    }

    public function update($id)
    {
        $model = new M_notifikasi();
        $laporanModel = new M_laporan();

        $id_laporan = $this->request->getPost('id_laporan');
        $judul_manual = $this->request->getPost('judul_manual');
        $pesan = $this->request->getPost('pesan');
        $id_user = $this->request->getPost('id_user');
        $provinsi_id = $this->request->getPost('provinsi_id');
        $kabupaten_id = $this->request->getPost('kabupaten_id');

        if ($id_laporan) {
            $laporan = $laporanModel->find($id_laporan);
            $judul = $laporan ? $laporan['judul'] : '';
        } elseif ($judul_manual) {
            $judul = $judul_manual;
        } else {
            return redirect()->back()->with('error', 'Judul atau Laporan harus diisi.');
        }

        $data = [
            'judul'        => $judul,
            'pesan'        => $pesan,
            'id_user'      => $id_user ?: null,
            'id_laporan'   => $id_laporan ?: null, 
            'provinsi_id'  => $provinsi_id ?: null,
            'kabupaten_id' => $kabupaten_id ?: null,
            'dikirim_oleh' => session('id_user'),
        ];

        $model->update($id, $data);

        return redirect()->to(base_url('notifikasi'))->with('success', 'Notifikasi berhasil diperbarui.');
    }


}
