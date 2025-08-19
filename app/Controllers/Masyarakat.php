<?php

namespace App\Controllers;

use App\Models\M_user;
use App\Models\M_laporan;
use App\Models\M_wilayah;
use App\Models\M_notifikasi;
use CodeIgniter\HTTP\RedirectResponse;

class Masyarakat extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $userId = session('id_user');

        $user = $this->db->table('user')->where('id_user', $userId)->get()->getRowArray();

        $prov_id = $user['provinsi_id'] ?? '';
        $kab_id = $user['kabupaten_id'] ?? '';

        $db = \Config\Database::connect();

        $provinsi = $db->query("SELECT provinsi FROM wilayah WHERE provinsi_id = ?", [$prov_id])->getRowArray();
        $kabupaten = $db->query("SELECT kabupaten FROM wilayah WHERE kabupaten_id = ?", [$kab_id])->getRowArray();

        $himbauan = $db->query("
            SELECT 
                konfirmasi.id_konfirmasi,
                konfirmasi.status_tindak,
                konfirmasi.waktu_tindak,
                laporan.kategori,
                laporan.kategori_lainnya,
                laporan.judul,
                laporan.deskripsi,
                laporan.foto_bukti,
                laporan.waktu_lapor
            FROM konfirmasi
            JOIN laporan ON konfirmasi.id_laporan = laporan.id_laporan
            WHERE 
                laporan.provinsi_id = ?
                AND laporan.kabupaten_id LIKE ?
                AND konfirmasi.status_tindak IN ('Diproses', 'Selesai')
            ORDER BY konfirmasi.waktu_tindak DESC
        ", [$prov_id, '%' . $kab_id . '%'])->getResultArray();

        $notifModel = new M_notifikasi();
        $notifList = $notifModel
            ->where('id_user', $userId)
            ->orderBy('dikirim_pada', 'DESC')
            ->findAll(5);
        $jumlahNotif = count($notifList);

        return view('masyarakat/dashboard', [
            'himbauan' => $himbauan,
            'nama_provinsi' => $provinsi['provinsi'] ?? '',
            'nama_kabupaten' => $kabupaten['kabupaten'] ?? '',
            'notifList' => $notifList,
            'jumlahNotif' => $jumlahNotif, 
        ]);
    }

    public function profil()
    {
        $model = new M_user();
        $id_user = session()->get('id_user'); 

        $data = [
            'title' => 'Profil',
            'user'  => $model->getUserByIdWithWilayah($id_user),
        ];

        echo view('masyarakat/profile', $data);
    }

    public function getProvinsi()
    {
        $data = $this->db->table('wilayah')
            ->select('provinsi_id, provinsi')
            ->groupBy('provinsi_id')
            ->get()
            ->getResult();

        return $this->response->setJSON($data);
    }

    public function getKabupaten($provinsi_id)
    {
        $data = $this->db->table('wilayah')
            ->select('kabupaten_id, kabupaten')
            ->where('provinsi_id', $provinsi_id)
            ->groupBy('kabupaten_id')
            ->get()
            ->getResult();

        return $this->response->setJSON($data);
    }

    public function update()
    {
        $userId = session()->get('id_user');
        $userModel = new M_user();

        $data = [
            'nama'            => $this->request->getPost('nama'),
            'nomor'           => $this->request->getPost('nomor'),
            'provinsi_id'     => $this->request->getPost('provinsi_id'),
            'kabupaten_id'    => $this->request->getPost('kabupaten_id'),
            'alamat_lengkap'  => $this->request->getPost('alamat_lengkap'),
            'lokasi_lat'      => $this->request->getPost('lokasi_lat'),
            'lokasi_lng'      => $this->request->getPost('lokasi_lng'),
        ];

        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaBaru = $foto->getRandomName();
            $foto->move('uploads/profil', $namaBaru);
            $data['foto'] = $namaBaru;

            $user = $userModel->find($userId);
            if ($user && isset($user['foto']) && $user['foto']) {
                $oldPath = FCPATH . 'uploads/profil/' . $user['foto'];
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
        }

        $userModel->update($userId, $data);

        return redirect()->to(base_url('masyarakat/profil'))->with('success', 'Profil berhasil diperbarui.');
    }

    public function proses()
    {
        $data = [
            'title' => 'Laporan Terkirim',
        ];

        echo view('masyarakat/sukses', $data); 
    }

    public function riwayat()
    {
        $laporanModel = new M_laporan();
        $id_user = session()->get('id_user');

        $data['laporan'] = $laporanModel
            ->where('id_user', $id_user)
            ->orderBy('waktu_lapor', 'DESC')
            ->findAll();

        echo view('masyarakat/riwayat', $data);
    }

    public function detail($id)
    {
        $id_user = session()->get('id_user');
        $M_laporan = new M_laporan();

        $laporan = $M_laporan->getLaporanByUser($id, $id_user);

        $data = [
            'title' => 'Detail Laporan Himbauan Darurat',
            'laporan' => $laporan
        ];

        return view('masyarakat/detail_laporan', $data);
    }

    public function loadNotifikasi()
    {
        $id_user = session()->get('id_user');
        
        $notifModel = new M_notifikasi();
        
        $data['jumlahNotif'] = $notifModel
            ->whereIn('id_laporan', function($builder) use ($id_user) {
                $builder->select('id_laporan')->from('laporan')->where('id_user', $id_user);
            })->countAllResults();

        $data['notifList'] = $notifModel
            ->whereIn('id_laporan', function($builder) use ($id_user) {
                $builder->select('id_laporan')->from('laporan')->where('id_user', $id_user);
            })
            ->orderBy('dikirim_pada', 'DESC')
            ->limit(5)
            ->findAll();

        return $data;
    }

    public function notifikasi()
    {
        $modelUser = new M_user();
        $modelNotif = new M_notifikasi();
        
        $id_user = session()->get('id_user');

        $userData = $modelUser->getUserByIdWithWilayah($id_user);

        if ($id_user) {
            $notifikasi = $modelNotif->getNotifByUserOrRegion(
                $id_user,
                $userData['provinsi_id'],
                $userData['kabupaten_id']
            );
        } else {
            $notifikasi = $modelNotif->getNotifByUserOrRegion(
                null,
                $userData['provinsi_id'],
                $userData['kabupaten_id']
            );
        }

        $data = [
            'title' => 'Notifikasi',
            'user'  => $userData,
            'notifikasi' => $notifikasi
        ];

        echo view('masyarakat/notif', $data);
    }



}