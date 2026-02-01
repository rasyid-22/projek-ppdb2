<section class="min-h-screen bg-cover bg-center flex items-center justify-center"
style="background-image:url('assets/img/halaman-utama-4.jpg')">

<div class="absolute inset-0 bg-blue-900/70"></div>

<div class="relative z-10 text-center text-white">
  <h1 class="text-4xl font-bold mb-4">SMK ISFI BANJARMASIN</h1>
  <button onclick="openAuth()"
    class="bg-white text-blue-700 px-8 py-3 rounded-lg">
    Login / Daftar
  </button>
  <a href="?page=ppdb-pengumuman">
    <button class="bg-white text-blue-700 px-8 py-3 rounded-lg shadow-md hover:bg-gray-100 transition">
        Pengumuman
    </button>
</a>
</div>
</section>

<!-- MODAL -->
<div id="authOverlay"
class="fixed inset-0 hidden items-center justify-center bg-black/60 z-50">

<div class="bg-white w-full max-w-md rounded-xl">

<!-- TAB -->
<div class="grid grid-cols-3 text-center border-b">
  <button onclick="switchTab('admin')" id="tabAdmin"
    class="py-3 border-b-2 border-blue-600 font-semibold text-blue-600">
    Admin
  </button>
  <button onclick="switchTab('user')" id="tabUser"
    class="py-3 font-semibold text-gray-500">
    User
  </button>
  <button onclick="switchTab('register')" id="tabRegister"
    class="py-3 font-semibold text-gray-500">
    Daftar
  </button>
</div>

<!-- LOGIN ADMIN -->
<form action="index.php?page=login-admin" method="POST"
id="adminForm" class="p-6 space-y-4">

<input name="email" required placeholder="Email Admin"
class="w-full border px-3 py-2 rounded">

<input type="password" name="password" required placeholder="Password"
class="w-full border px-3 py-2 rounded">

<button class="w-full bg-blue-600 text-white py-2 rounded">
Login Admin
</button>
</form>

<!-- LOGIN USER -->
<?php 
include 'login_user.php'; 
?>

<!-- REGISTER -->
<form action="index.php?page=registrasi" method="POST"
class="px-6 py-6 space-y-4 hidden" id="registerForm">

<input name="nama" required placeholder="Nama Lengkap"
class="w-full border px-3 py-2 rounded">

<input name="nisn" required placeholder="NISN"
class="w-full border px-3 py-2 rounded">

<input type="email" name="email" required placeholder="Email"
class="w-full border px-3 py-2 rounded">

<input type="password" name="password" required placeholder="Password"
class="w-full border px-3 py-2 rounded">

<button class="w-full bg-blue-600 text-white py-2 rounded">
Daftar Akun
</button>
</form>

<div class="text-center pb-4">
<button onclick="closeAuth()" class="text-sm text-gray-500">Tutup</button>
</div>

</div>
</div>

<script>
const overlay = document.getElementById('authOverlay');
const adminForm = document.getElementById('adminForm');
const userForm = document.getElementById('userForm');
const registerForm = document.getElementById('registerForm');
const tabAdmin = document.getElementById('tabAdmin');
const tabUser = document.getElementById('tabUser');
const tabRegister = document.getElementById('tabRegister');

function openAuth(){
  overlay.classList.remove('hidden');
  overlay.classList.add('flex');
}

function closeAuth(){
  overlay.classList.add('hidden');
}

function switchTab(tab){
  adminForm.classList.add('hidden');
  userForm.classList.add('hidden');
  registerForm.classList.add('hidden');

  tabAdmin.className = tabUser.className = tabRegister.className =
    'py-3 font-semibold text-gray-500';

  if(tab === 'admin'){
    adminForm.classList.remove('hidden');
    tabAdmin.classList.add('text-blue-600','border-b-2');
  }
  if(tab === 'user'){
    userForm.classList.remove('hidden');
    tabUser.classList.add('text-blue-600','border-b-2');
  }
  if(tab === 'register'){
    registerForm.classList.remove('hidden');
    tabRegister.classList.add('text-blue-600','border-b-2');
  }
}
</script>
