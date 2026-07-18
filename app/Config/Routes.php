<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Landing::index');

//  login pendaftar
$routes->get('/login-magang-dulu12', 'Auth::login');
$routes->post('/login-magang-dulu12', 'Auth::prosesLogin');

// login admin
$routes->get('/admin-login-rahasia12', 'Auth::loginAdmin');
$routes->post('/admin-login-rahasia12', 'Auth::prosesLoginAdmin');

// logout
$routes->get('/logout-magang-aja12', 'Auth::logout');

// dashboard
$routes->get('/admin/dashboard-admin-ku12', 'Dashboard::admin');
$routes->get('/pendaftar/dashboard-pendaftar-ku12', 'Dashboard::pendaftar');

//pendaftaran magang
$routes->get('/pengisian-formulir-magang-pendaftaran-ku12', 'Pendaftaran::index');
$routes->post('/pengisian-formulir-magang-pendaftaran-ku12', 'Pendaftaran::simpan');

//Status Pendaftar
$routes->get('/cek-status-pendaftaran-magang-ku12', 'Pendaftaran::status');

//download pdf untuk pendaftar
$routes->get('/download-pdf-pendaftaran-ku12', 'Pendaftaran::downloadPdf');

//Admin
$routes->get('/admin/keseluruhan-data-pendaftaran-ku12', 'Admin::dataPendaftar');
$routes->get('/admin/penerimaan-pendaftaran-magang-ku12/(:num)', 'Admin::terima/$1');
$routes->get('/admin/penolakan-pendaftaran-magang-ku12/(:num)', 'Admin::tolak/$1');
$routes->get('/admin/detail-data-pendaftaran-magang-ku12/(:num)', 'Admin::detail/$1');

$routes->get('/admin/pilihan-posisi-magang-ku12', 'PosisiMagang::index');
$routes->get('/admin/penambahan-posisi-magang-ku12', 'PosisiMagang::tambah');
$routes->post('/admin/penyimpanan-posisi-magang-ku12', 'PosisiMagang::simpan');
$routes->get('/admin/pengeditan-posisi-magang-ku12/(:num)', 'PosisiMagang::edit/$1');
$routes->post('/admin/pembaruan-posisi-magang-ku12/(:num)', 'PosisiMagang::update/$1');
$routes->get('/admin/penghapusan-posisi-magang-ku12/(:num)', 'PosisiMagang::hapus/$1');

//download pdf untuk admin
$routes->get('/admin/download-pdf-pendaftaran/(:num)', 'Admin::downloadPdf/$1');
//download excel untuk admin
$routes->get('/admin/export-excel-pendaftaran', 'Admin::exportExcel');

//untuk menu pengaturan admin
$routes->get('/admin/pengaturan-ku12', 'Pengaturan::index');
$routes->post('/admin/pengaturan-update-ku12', 'Pengaturan::update');
