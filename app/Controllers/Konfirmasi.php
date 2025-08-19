<?php

namespace App\Controllers;

use App\Models\M_laporan;
use App\Models\M_konfirmasi;

class Konfirmasi extends BaseController
{
    protected $db;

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
        
        $model = new M_konfirmasi();
        $db = \Config\Database::connect();

        $status = $this->request->getGet('status_tindak'); 

        $data = [
            'title'      => 'Konfirmasi Himbauan Darurat',
            'konfirmasi' => $model->getKonfirmasiLengkap($status), 
            'instansi'   => $db->table('instansi')->get()->getResultArray(),
            'status'     => $status 
        ];

        echo view('header');
        echo view('menu');
        echo view('konfirmasi/v_konfirmasi', $data); 
        echo view('footer');
    }

    public function ajax_data()
    {
        $status = $this->request->getGet('status_tindak');
        $model = new M_konfirmasi();
        $db = \Config\Database::connect();

        $data = [
            'konfirmasi' => $model->getKonfirmasiLengkap($status),
            'instansi'   => $db->table('instansi')->get()->getResultArray()
        ];

        return view('konfirmasi/data_konfirmasi', $data);
    }

    public function update_instansi()
    {
        if ($this->request->isAJAX()) {
            $id_konfirmasi = $this->request->getPost('id_konfirmasi');
            $id_instansi = $this->request->getPost('id_instansi');

            $this->db->table('konfirmasi')
                ->where('id_konfirmasi', $id_konfirmasi)
                ->update(['id_instansi' => $id_instansi]);

            return $this->response->setJSON(['status' => 'success']);
        }
    }

    public function update_catatan()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id_konfirmasi');
            $catatan = $this->request->getPost('catatan_admin');

            $this->db->table('konfirmasi')
                ->where('id_konfirmasi', $id)
                ->update(['catatan_admin' => $catatan]);

            return $this->response->setJSON(['status' => 'success']);
        }
    }

    public function update_waktu()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id_konfirmasi');
            $waktu = $this->request->getPost('waktu_tindak');

            $this->db->table('konfirmasi')
                ->where('id_konfirmasi', $id)
                ->update(['waktu_tindak' => $waktu]);

            return $this->response->setJSON(['status' => 'success']);
        }
    }

    public function tindak_selesai($id_konfirmasi)
    {
        $model = new M_Konfirmasi();
        $db = \Config\Database::connect();

        $model->update($id_konfirmasi, [
            'status_tindak' => 'Selesai',
            'catatan_admin' => $this->request->getPost('catatan_admin'),
            'waktu_tindak'  => date('Y-m-d H:i:s')
        ]);

        $konfirmasi = $model->find($id_konfirmasi);
        if ($konfirmasi && isset($konfirmasi['id_laporan'])) {
            $db->table('laporan')->update(['status' => 'Selesai'], ['id_laporan' => $konfirmasi['id_laporan']]);
        }

        return redirect()->back()->with('success', 'Laporan telah ditandai selesai.');
    }

    public function tindak_gagal($id_konfirmasi)
    {
        $model = new M_Konfirmasi();
        $db = \Config\Database::connect();

        $model->update($id_konfirmasi, [
            'status_tindak' => 'Gagal',
            'catatan_admin' => $this->request->getPost('catatan_admin'),
            'waktu_tindak'  => date('Y-m-d H:i:s')
        ]);

        $konfirmasi = $model->find($id_konfirmasi);
        if ($konfirmasi && isset($konfirmasi['id_laporan'])) {
            $db->table('laporan')->update(['status' => 'Gagal'], ['id_laporan' => $konfirmasi['id_laporan']]);
        }

        return redirect()->back()->with('success', 'Laporan ditandai gagal.');
    }

    public function detail($id)
    {
        $session = session();
        $user_id = $session->get('id_user'); 
        $user_level = $session->get('level'); 

        // $logModel = new \App\Models\M_log();
        $M_laporan = new M_konfirmasi();

        $konfirmasi = $M_laporan->getKonfirmasiById($id);

        // if (!$user) {
        //     $logModel->saveLog($user_id, "id_user={$user_id} tidak menemukan data user ID {$id}", $ip_address);
        //     return redirect()->to(base_url('user/tabel_user'))->with('error', 'Data user tidak ditemukan.');
        // }

        // $logModel->saveLog($user_id, "id_user={$user_id} berhasil melihat detail user ID {$id}", $ip_address);

        $data = [
            'title' => 'Detail Konfirmasi Himbauan Darurat',
            'konfirmasi' => $konfirmasi
        ];

        echo view('header');
        echo view('menu');
        echo view('konfirmasi/detail', $data); 
        echo view('footer');
    }

    public function tambah()
    {
        $data = [
            'title' => 'Tambah konfirmasi Himbauan Darurat',
        ];

        echo view('header');
        echo view('menu');
        echo view('konfirmasi/tambah_konfirmasi', $data); 
        echo view('footer');
    }

    public function simpan()
    {
        $konfirmasi = new M_konfirmasi(); 

        $data = [
            'id_user' => session()->get('id_user'), 
            'kategori' => $this->request->getPost('kategori'),
            'kategori_lainnya' => $this->request->getPost('kategori') == 'Lainnya' ? $this->request->getPost('kategori_lainnya') : null,
            'judul' => $this->request->getPost('judul'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'alamat_lengkap' => $this->request->getPost('alamat_lengkap'),
            'latitude' => $this->request->getPost('latitude'),
            'longitude' => $this->request->getPost('longitude'),
        ];

        $dataImages = json_decode($this->request->getPost('foto_bukti_data'), true);
        $savedFiles = [];

        if ($dataImages && is_array($dataImages)) {
            foreach ($dataImages as $imgData) {
                $newName = uniqid() . '-' . preg_replace('/[^a-zA-Z0-9\._-]/', '', $imgData['name']);
                $imgContent = explode(',', $imgData['dataUrl'])[1];
                file_put_contents('uploads/foto_bukti/' . $newName, base64_decode($imgContent));
                $savedFiles[] = $newName;
            }
        }

        $data['foto_bukti'] = json_encode($savedFiles); 

        $konfirmasi->insert($data);

        return redirect()->to('/konfirmasi')->with('success', 'konfirmasi berhasil dikirim');
    }

    public function delete($id)
    {
        $konfirmasiModel = new M_konfirmasi();
        $laporanModel = new M_laporan();

        $konfirmasi = $konfirmasiModel->find($id);

        if ($konfirmasi) {
            $konfirmasiModel->delete($id);

            $laporanModel->update($konfirmasi['id_laporan'], [
                'status' => 'Menunggu'
            ]);

            return redirect()->to('konfirmasi')->with('success', 'Konfirmasi berhasil dihapus dan status laporan diubah menjadi Menunggu.');
        } else {
            return redirect()->to('konfirmasi')->with('error', 'Data konfirmasi tidak ditemukan.');
        }
    }

    private function uploadGambar()
    {
        $file = $this->request->getFile('foto_bukti');
        if ($file && $file->isValid()) {
            $newName = $file->getRandomName();
            $file->move('uploads/konfirmasi/', $newName);
            return 'uploads/konfirmasi/' . $newName;
        }
        return null;
    }
}
