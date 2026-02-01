<?php
include __DIR__ . '/../../config/database.php';

$nama     = mysqli_real_escape_string($connect, $_POST['nama']);
$nisn     = mysqli_real_escape_string($connect, $_POST['nisn']);
$email    = mysqli_real_escape_string($connect, $_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// cek nisn
$cek = mysqli_query($connect,
  "SELECT id FROM users WHERE nisn='$nisn'"
);

if (mysqli_num_rows($cek) > 0) {
  die("NISN sudah terdaftar");
}

// simpan
mysqli_query($connect,
  "INSERT INTO users (nama, nisn, email, password, role)
   VALUES ('$nama','$nisn','$email','$password','user')"
);

// AUTO LOGIN SETELAH REGISTER
$_SESSION['user'] = [
  'nama' => $nama,
  'nisn' => $nisn,
  'role' => 'user'
];

header("Location: index.php?page=login-user");
exit;
