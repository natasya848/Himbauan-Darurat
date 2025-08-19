<?php

namespace App\Controllers;

use App\Models\M_instansi;

class Instansi extends BaseController
{
    public function index()
    {
        $role = session()->get('role');
        if (!in_array($role, ['Admin', 'Super Admin'])) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }
        
        $model = new M_instansi();
        $data = [
            'title'    => 'Instansi Himbauan Darurat',
            'instansi' => $model->findAll(),
        ];

        echo view('header');
        echo view('menu');
        echo view('instansi/v_instansi', $data); 
        echo view('footer');
    }

    public function tambah()
    {
        $data = [
            'title' => 'Tambah Instansi',
        ];

        echo view('header');
        echo view('menu');
        echo view('instansi/tambah_instansi', $data); 
        echo view('footer');
    }

    public function simpan()
    {
        $model = new M_instansi();

        $data = [
            'nama_instansi'     => $this->request->getPost('nama_instansi'),
            'jenis_instansi'    => $this->request->getPost('jenis_instansi'),
            'telepon'           => $this->request->getPost('telepon'),
            'lokasi'            => $this->request->getPost('lokasi'),
            'jam_operasional'   => $this->request->getPost('jam_operasional'),
            'status'            => $this->request->getPost('status'),
            'latitude'          => $this->request->getPost('latitude'),
            'longitude'         => $this->request->getPost('longitude'),
        ];

        $model->insert($data);

        return redirect()->to('/instansi')->with('success', 'Data instansi berhasil disimpan');
    }

    public function edit($id)
    {
        $model = new M_instansi();
        $data['title'] = 'Edit Instansi';
        $data['instansi'] = $model->asObject()->find($id);

        if (!$data['instansi']) {
            return redirect()->to('/instansi')->with('error', 'Instansi tidak ditemukan.');
        }

        echo view('header', $data);
        echo view('menu');
        echo view('instansi/edit_instansi', $data);
        echo view('footer');
    }

    public function update($id)
    {
        $model = new M_instansi();
        $instansi = $model->find($id);

        if (!$instansi) {
            return redirect()->to('/instansi')->with('error', 'Instansi tidak ditemukan.');
        }

        $nama = $this->request->getPost('nama_instansi');
        $jenis = $this->request->getPost('jenis_instansi');
        $telepon = $this->request->getPost('telepon');
        $lokasi = $this->request->getPost('lokasi');
        $jam = $this->request->getPost('jam_operasional');
        $status = $this->request->getPost('status');
        $latitude = $this->request->getPost('latitude');
        $longitude = $this->request->getPost('longitude');

        $data = [
            'nama_instansi'     => $nama,
            'jenis_instansi'    => $jenis,
            'telepon'           => $telepon,
            'lokasi'            => $lokasi,
            'jam_operasional'   => $jam,
            'status'            => $status,
            'latitude'          => $latitude,
            'longitude'         => $longitude,
        ];

        $model->update($id, $data);

        return redirect()->to('/instansi')->with('success', 'Data instansi berhasil diperbarui.');
    }

    public function hapus($id)
    {
        $model = new M_instansi();
        $model->delete($id);
        return redirect()->to('/instansi');
    }
}
