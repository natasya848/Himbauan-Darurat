<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/admin', 'Admin::index');
$routes->get('/home', 'Home::index');
$routes->get('/login', 'Login::index');
$routes->post('/login/aksi_login', 'Login::aksi_login'); 
$routes->get('/logout', 'Logout::index');
$routes->get('/register', 'Register::index');
$routes->post('/register/aksi_register', 'Register::aksi_register'); 
$routes->post('register/getKabupaten', 'Register::getKabupaten');
$routes->post('/register/kirimWAAktivasi', 'Register::kirimWAAktivasi');

$routes->get('/aktivasi', 'Aktivasi::aktivasi');
$routes->post('/aktivasi/cek', 'Aktivasi::cek');
$routes->post('aktivasi/kirimulang', 'Aktivasi::kirimUlangKode');

$routes->get('/masyarakat', 'Masyarakat::index');
$routes->get('/masyarakat/profil', 'Masyarakat::profil');
$routes->get('/masyarakat/get_provinsi', 'Masyarakat::getProvinsi');
$routes->get('/masyarakat/get_kabupaten/(:segment)', 'Masyarakat::getKabupaten/$1');
$routes->post('/masyarakat/update', 'Masyarakat::update');
$routes->get('/masyarakat/proses', 'Masyarakat::proses');
$routes->get('/masyarakat/riwayat', 'Masyarakat::riwayat');
$routes->get('/masyarakat/detail/(:num)', 'Masyarakat::detail/$1');
$routes->get('/masyarakat/notifikasi', 'Masyarakat::notifikasi');

$routes->get('/instansi', 'Instansi::index');
$routes->get('/instansi/tambah', 'Instansi::tambah');
$routes->post('/instansi/simpan', 'Instansi::simpan');
$routes->get('/instansi/edit/(:num)', 'Instansi::edit/$1');
$routes->post('/instansi/update/(:num)', 'Instansi::update/$1');
$routes->get('/instansi/hapus/(:num)', 'Instansi::hapus/$1');

$routes->get('/laporan', 'Laporan::index');
$routes->get('/laporan/tambah', 'Laporan::tambah');
$routes->post('/laporan/simpan', 'Laporan::simpan');
$routes->post('/laporan/konfirmasi/(:num)', 'Laporan::konfirmasi/$1');
$routes->get('/laporan/tolak/(:num)', 'Laporan::tolak/$1');
$routes->get('/laporan/proses/(:num)', 'Laporan::proses/$1');
$routes->get('/laporan/detail/(:num)', 'Laporan::detail/$1');
$routes->get('/laporan/ajax_data', 'Laporan::ajax_data');
$routes->get('/laporan/darurat', 'Laporan::darurat');
$routes->post('/laporan/kirim', 'Laporan::kirim');

$routes->get('/konfirmasi', 'Konfirmasi::index');
$routes->post('/konfirmasi/tindak_selesai/(:num)', 'Konfirmasi::tindak_selesai/$1');
$routes->post('/konfirmasi/tindak_gagal/(:num)', 'Konfirmasi::tindak_gagal/$1');
$routes->post('/konfirmasi/update_instansi', 'Konfirmasi::update_instansi');
$routes->post('/konfirmasi/update_catatan', 'Konfirmasi::update_catatan');
$routes->post('/konfirmasi/update_waktu', 'Konfirmasi::update_waktu');
$routes->get('/konfirmasi/ajax_data', 'Konfirmasi::ajax_data');
$routes->get('/konfirmasi/detail/(:num)', 'Konfirmasi::detail/$1');
$routes->get('/konfirmasi/delete/(:num)', 'Konfirmasi::delete/$1');

$routes->get('/user', 'User::index');
$routes->get('/user/edit/(:num)', 'User::edit_user/$1');
$routes->get('/user/tambah', 'User::tambah');
$routes->post('/user/simpan', 'User::simpan');
$routes->get('/user/detail/(:num)', 'User::detail/$1');

$routes->get('/notifikasi', 'Notifikasi::index');
$routes->post('notifikasi/getKabupaten', 'Notifikasi::getKabupaten');
$routes->get('/notifikasi/tambah', 'Notifikasi::tambah');
$routes->post('/notifikasi/simpan', 'Notifikasi::simpan');
$routes->get('/notifikasi/edit/(:num)', 'Notifikasi::edit/$1');
$routes->post('/notifikasi/update/(:num)', 'Notifikasi::update/$1');