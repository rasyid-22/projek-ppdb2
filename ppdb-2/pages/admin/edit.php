<?php
require "config/connection.php";

$nisn = $_GET['nisn'];
$data = mysqli_query($connect, "SELECT * FROM tb_siswa WHERE nisn='$nisn'");
$row = mysqli_fetch_assoc($data);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nama = $_POST["nama_siswa"];
  $no_hp = $_POST["no_hp"];
  $sekolah = $_POST["sekolah_asal"];
  $status = $_POST["status"];
  $alamat = $_POST["alamat"];
  $nilai = $_POST["nilai"];

  mysqli_query($connect, "UPDATE tb_siswa SET
    nama_siswa='$nama',
    no_hp='$no_hp',
    sekolah_asal='$sekolah',
    status='$status',
    alamat='$alamat',
    nilai='$nilai'
    WHERE nisn='$nisn'");

  header("Location: beranda.php");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Data</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="flex">
<?php include 'sidebar.php'; ?>

<div class="w-full p-6 flex justify-center">
<div class="bg-white p-5 rounded-lg shadow w-full max-w-3xl">
<h2 class="text-xl font-bold mb-4">Edit Data Siswa</h2>

<form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
<input value="<?= $row['nama_siswa']; ?>" name="nama_siswa" class="border p-2 rounded">
<input value="<?= $row['no_hp']; ?>" name="no_hp" class="border p-2 rounded">
<input value="<?= $row['sekolah_asal']; ?>" name="sekolah_asal" class="border p-2 rounded">
<input value="<?= $row['status']; ?>" name="status" class="border p-2 rounded">
<input value="<?= $row['nilai']; ?>" name="nilai" class="border p-2 rounded">
<div class="md:col-span-2">
<input value="<?= $row['alamat']; ?>" name="alamat" class="border p-2 rounded w-full">
</div>
<button class="md:col-span-2 bg-blue-600 text-white py-2 rounded">
Update
</button>
</form>

</div>
</div>
</div>
</body>
</html>
