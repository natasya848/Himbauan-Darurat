<?php

namespace App\Controllers;

use App\Models\M_laporan;
use App\Models\M_user;
use App\Models\M_konfirmasi;

class Laporan extends BaseController
{
    public function index()
    {
        
        $role = session()->get('role');
        if (!in_array($role, ['Admin', 'Super Admin'])) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }
        $model = new M_laporan();
        $status = $this->request->getGet('status');

        if ($status) {
            $laporan = $model->getLaporanByStatus($status);
        } else {
            $laporan = $model->getAllLaporanWithUser();
        }

        $data = [
            'title'   => 'Laporan Himbauan Darurat',
            'laporan' => $laporan,
            'status'  => $status,
        ];

        echo view('header');
        echo view('menu');
        echo view('laporan/v_laporan', $data);
        echo view('footer');
    }

    public function ajax_data()
    {
        $status = $this->request->getGet('status');

        $model = new M_laporan();

        if ($status && in_array($status, ['Kecelakaan', 'Kebakaran', 'Kriminal', 'Bencana Alam', 'Lainnya'])) {
        $data['laporan'] = $model
            ->select('laporan.*, user.nama, user.nomor')
            ->join('user', 'user.id_user = laporan.id_user')
            ->where('laporan.kategori', $status)
            ->findAll();
        } else {
            $data['laporan'] = $model
                ->select('laporan.*, user.nama, user.nomor')
                ->join('user', 'user.id_user = laporan.id_user')
                ->findAll();
        }

        return view('laporan/data_laporan', $data);
    }

    public function tambah()
    {
        $data = [
            'title' => 'Tambah Laporan Himbauan Darurat',
        ];

        echo view('header');
        echo view('menu');
        echo view('laporan/tambah_laporan', $data); 
        echo view('footer');
    }

    public function simpan()
    {
        $laporan = new M_laporan(); 
        $userModel = new M_user(); 

        $id_user = session()->get('id_user');
        $user = $userModel->find($id_user); 
        
        if (!$user) {
            return redirect()->back()->with('error', 'Data pengguna tidak ditemukan');
        }

        $data = [
            'id_user' => $id_user, 
            'kategori' => $this->request->getPost('kategori'),
            'kategori_lainnya' => $this->request->getPost('kategori') == 'Lainnya' ? $this->request->getPost('kategori_lainnya') : null,
            'judul' => $this->request->getPost('judul'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'alamat_lengkap' => $this->request->getPost('alamat_lengkap'),
            'latitude' => $this->request->getPost('latitude'),
            'longitude' => $this->request->getPost('longitude'),
            'provinsi_id' => $user['provinsi_id'] ?? null,
            'kabupaten_id' => $user['kabupaten_id'] ?? null,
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

        $laporan->insert($data);

        return redirect()->to('/laporan')->with('success', 'Laporan berhasil dikirim');
    }


    public function konfirmasi($id_laporan)
    {
        $modelLaporan = new M_Laporan();
        $modelKonfirmasi = new M_Konfirmasi();

        $catatan = $this->request->getPost('catatan_admin');

        $modelKonfirmasi->insert([
            'id_laporan'    => $id_laporan,
            'id_admin'      => session()->get('id_user'),
            'catatan_admin' => $catatan,
            'status_tindak' => 'Diproses', 
            'waktu_tindak'  => null
        ]);

        $modelLaporan->update($id_laporan, ['status' => 'Diproses']);
        return redirect()->back()->with('success', 'Laporan berhasil dikonfirmasi.');
    }

    public function tolak($id_laporan)
    {
        $modelLaporan = new M_Laporan();

        $modelLaporan->update($id_laporan, ['status' => 'Ditolak']);
        return redirect()->back()->with('success', 'Laporan telah ditolak.');
    }

    // public function proses($id_laporan)
    // {
    //     $modelLaporan = new M_Laporan();
    //     $modelKonfirmasi = new M_Konfirmasi();

    //     $modelLaporan->update($id_laporan, ['status' => 'Diproses']);

    //     $modelKonfirmasi->where('id_laporan', $id_laporan)->set(['waktu_tindak' => date('Y-m-d H:i:s')])->update();

    //     return redirect()->back()->with('success', 'Laporan sedang diproses.');
    // }

    public function delete($id)
    {
        $model = new LaporanModel();
        $model->delete($id);
        return redirect()->to('/laporan')->with('success', 'Laporan berhasil dihapus.');
    }

    private function uploadGambar()
    {
        $file = $this->request->getFile('foto_bukti');
        if ($file && $file->isValid()) {
            $newName = $file->getRandomName();
            $file->move('uploads/laporan/', $newName);
            return 'uploads/laporan/' . $newName;
        }
        return null;
    }

    public function detail($id)
    {
        $session = session();
        $user_id = $session->get('id_user'); 
        $user_level = $session->get('level'); 

        // $logModel = new \App\Models\M_log();
        $M_laporan = new M_laporan();

        $laporan = $M_laporan->getLaporanById($id);

        // if (!$user) {
        //     $logModel->saveLog($user_id, "id_user={$user_id} tidak menemukan data user ID {$id}", $ip_address);
        //     return redirect()->to(base_url('user/tabel_user'))->with('error', 'Data user tidak ditemukan.');
        // }

        // $logModel->saveLog($user_id, "id_user={$user_id} berhasil melihat detail user ID {$id}", $ip_address);

        $data = [
            'title' => 'Detail Laporan Himbauan Darurat',
            'laporan' => $laporan
        ];

        echo view('header');
        echo view('menu');
        echo view('laporan/detail', $data); 
        echo view('footer');
    }

    public function darurat()
    {
        $data = [
            'title' => 'Laporan Himbauan Darurat',
        ];

        echo view('laporan/tambah_darurat', $data); 
    }

    public function kirim()
    {
        $laporan = new M_laporan(); 
        $userModel = new M_user(); 

        $id_user = session()->get('id_user');
        $user = $userModel->find($id_user); 

        if (!$user) {
            return redirect()->back()->with('error', 'Data pengguna tidak ditemukan');
        }

        $data = [
            'id_user' => $id_user, 
            'kategori' => $this->request->getPost('kategori'),
            'kategori_lainnya' => $this->request->getPost('kategori') == 'Lainnya' ? $this->request->getPost('kategori_lainnya') : null,
            'judul' => $this->request->getPost('judul'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'alamat_lengkap' => $this->request->getPost('alamat_lengkap'),
            'latitude' => $this->request->getPost('latitude'),
            'longitude' => $this->request->getPost('longitude'),
            'provinsi_id' => $user['provinsi_id'] ?? null,
            'kabupaten_id' => $user['kabupaten_id'] ?? null,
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

        $laporan->insert($data);

        return redirect()->to('masyarakat/proses')->with('success', 'Laporan berhasil dikirim');
    }

}
