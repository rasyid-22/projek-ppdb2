<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: ?page=login');
    exit;
}
?>

<h1>Dashboard Admin</h1>
<p>Selamat datang!</p>
