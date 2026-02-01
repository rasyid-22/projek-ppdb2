  <?php
  require "config/connection.php";

  if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nisn = $_POST["nisn"];
    $nama = $_POST["nama_siswa"];
    $no_hp = $_POST["no_hp"];
    $sekolah = $_POST["sekolah_asal"];
    $status = $_POST["status"];
    $alamat = $_POST["alamat"];
    $nilai = $_POST["nilai"];

    $sql = "INSERT INTO tb_siswa
            (nisn,nama_siswa,no_hp,sekolah_asal,status,alamat,nilai)
            VALUES
            ('$nisn','$nama','$no_hp','$sekolah','$status','$alamat','$nilai')";
    mysqli_query($connect, $sql);

    header("Location: beranda.php");
    exit;
  }
  ?>

  <!DOCTYPE html>
  <html lang="id">
  <head>
    <meta charset="UTF-8">
    <title>Tambah Data</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="bg-gray-100">
  <div class="flex">
  <?php include 'sidebar.php'; ?>

  <div class="w-full p-6 flex justify-center">
  <div class="bg-white p-5 rounded-lg shadow w-full max-w-3xl">
  <h2 class="text-xl font-bold mb-4">Isi Data Siswa Baru</h2>

  <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <input name="nisn" placeholder="NISN" class="border p-2 rounded">
  <input name="nama_siswa" placeholder="Nama Siswa" class="border p-2 rounded">
  <input name="no_hp" placeholder="No HP" class="border p-2 rounded">
  <input name="sekolah_asal" placeholder="Sekolah Asal" class="border p-2 rounded">
  <input name="status" placeholder="Status" class="border p-2 rounded">
  <input name="nilai" placeholder="Nilai" class="border p-2 rounded">
  <div class="md:col-span-2">
  <input name="alamat" placeholder="Alamat" class="border p-2 rounded w-full">
  </div>
  <button class="md:col-span-2 bg-blue-600 text-white py-2 rounded">
  Simpan
  </button>
  </form>

  </div>
  </div>
  </div>
  </body>
  </html>
