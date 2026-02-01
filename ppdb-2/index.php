<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/routes/web.php';

$page = $_GET['page'] ?? '/';

if (isset($routes[$page])) {
    include __DIR__ . '/partials/header.php';
    include __DIR__ . '/partials/navbar.php';
    include __DIR__ . '/' . $routes[$page];
    include __DIR__ . '/partials/footer.php';
} else {
    echo "<h1 style='margin-top:100px;text-align:center'>
            404 - Halaman tidak ditemukan
          </h1>";
}
