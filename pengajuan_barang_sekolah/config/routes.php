<?php
// Route Configuration
$routes = [
    'home' => 'HomeController@index',
    'login' => 'AuthController@login',
    'logout' => 'AuthController@logout',
    
    // Guru Routes
    'guru/dashboard' => 'GuruController@dashboard',
    'guru/pengajuan' => 'GuruController@pengajuanList',
    'guru/pengajuan/tambah' => 'GuruController@pengajuanTambah',
    'guru/pengajuan/simpan' => 'GuruController@pengajuanSimpan',
    
    // Kepsek Routes
    'kepsek/dashboard' => 'KepsekController@dashboard',
    'kepsek/pengajuan' => 'KepsekController@pengajuanList',
    'kepsek/pengajuan/detail' => 'KepsekController@pengajuanDetail',
    'kepsek/pengajuan/keputusan' => 'KepsekController@pengajuanKeputusan',
    
    // TU Routes
    'tu/dashboard' => 'TUController@dashboard',
    'tu/pengajuan' => 'TUController@pengajuanList',
    'tu/pengajuan/proses' => 'TUController@prosesPengajuan',
];
?>