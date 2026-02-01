<?php
require "config/connection.php";

$nisn = $_GET['nisn'];
mysqli_query($connect, "DELETE FROM tb_siswa WHERE nisn='$nisn'");

header("Location: beranda.php");
exit;
