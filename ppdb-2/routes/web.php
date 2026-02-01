<?php
$routes = [
    // PUBLIC
    '/'                 => 'pages/home.php',
    'profil'            => 'pages/profil.php',
    'jurusan'           => 'pages/jurusan.php',
    'fasilitas'         => 'pages/fasilitas.php',
    'kontak'            => 'pages/kontak.php',

    // PPDB
    'ppdb'              => 'pages/ppdb/beranda.php',
    'ppdb-daftar'       => 'pages/ppdb/pendaftaran.php',
    'ppdb-pengumuman'   => 'pages/ppdb/pengumuman.php',  

    // AUTH
    'login'             => 'pages/auth/masuk.php',
    'logout'            => 'pages/auth/logout.php',
    'user-login-proses' => 'pages/auth/user_login_proses.php',
    'registrasi'        => 'pages/auth/registrasi.php',
    'success'           => 'pages/auth/registrasi_success.php',
    'login-user'        => 'pages/auth/login_user.php',
    
    // ADMIN
    'dashboard'         => 'pages/admin/dashboard.php',
    'admin-login-proses'=> 'pages/auth/admin_login_proses.php',
    'tanbah'            => 'pages/admin/create.php',
    'edit'              => 'pages/admin/edit.php',
    'hapus'             => 'pages/admin/delete.php',
];
?>
