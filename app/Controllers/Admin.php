<?php

namespace App\Controllers;

use App\Models\M_user;

class Admin extends BaseController
{
    public function index()
    {
        $role = session()->get('role');
        if (!in_array($role, ['Admin', 'Super Admin'])) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }
        
        echo view('header');
        echo view('menu');
        echo view('dashadmin');
        echo view('footer');
    }
}