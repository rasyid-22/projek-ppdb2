<?php
// Contoh Query: Pastikan variabel $connect sudah terdefinisi di file koneksi Anda
$data = mysqli_query($connect, "SELECT * FROM pendaftaran ORDER BY nama_siswa ASC");
?>

<section class="min-h-screen bg-gray-50 py-16 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-5xl mx-auto">
        
        <div class="text-center mb-12">
            <h1 class="text-blue-700 text-sm font-bold uppercase tracking-widest mb-3">Portal Akademik</h1>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4">Pengumuman Seleksi Siswa Baru</h2>
            <div class="h-1.5 w-24 bg-blue-600 mx-auto rounded-full"></div>
            <p class="mt-6 text-gray-600 text-lg">SMK ISFI Banjarmasin — Tahun Ajaran 2026/2027</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            
            <div class="bg-white p-6 border-b border-gray-100 flex justify-between items-center">
                <span class="text-gray-700 font-semibold">Daftar Hasil Kelulusan</span>
                <span class="text-xs bg-gray-100 px-3 py-1 rounded text-gray-500 uppercase font-mono">
                    Total: <?php echo mysqli_num_rows($data); ?> Peserta
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-blue-600 text-white">
                            <th class="px-6 py-4 text-sm font-semibold uppercase">Nama Lengkap</th>
                            <th class="px-6 py-4 text-sm font-semibold uppercase text-center">NISN</th>
                            <th class="px-6 py-4 text-sm font-semibold uppercase text-center">Hasil Seleksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php while ($row = mysqli_fetch_assoc($data)) : ?>
                        <tr class="hover:bg-blue-50/50 transition duration-150">
                            <td class="px-6 py-5">
                                <div class="flex items-center">
                                    <div class="h-8 w-8 rounded bg-blue-100 text-blue-600 flex items-center justify-center font-bold mr-3">
                                        <?php echo strtoupper(substr($row['nama_siswa'], 0, 1)); ?>
                                    </div>
                                    <span class="font-bold text-gray-800 tracking-tight">
                                        <?= htmlspecialchars($row['nama_siswa']); ?>
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-5 text-center font-mono text-gray-600">
                                <?= $row['nisn']; ?>
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex justify-center">
                                    <?php 
                                    $status = $row['status'];
                                    if ($status == 'Lulus') : ?>
                                        <span class="bg-green-100 text-green-700 border border-green-200 px-4 py-1.5 rounded-lg text-xs font-black flex items-center gap-2">
                                            <span class="w-2 h-2 bg-green-500 rounded-full"></span> LULUS
                                        </span>
                                    <?php elseif ($status == 'Tidak Lulus') : ?>
                                        <span class="bg-red-100 text-red-700 border border-red-200 px-4 py-1.5 rounded-lg text-xs font-black">
                                            TIDAK LULUS
                                        </span>
                                    <?php else : ?>
                                        <span class="bg-amber-100 text-amber-700 border border-amber-200 px-4 py-1.5 rounded-lg text-xs font-black">
                                            PROSES
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <?php if (mysqli_num_rows($data) == 0) : ?>
                <div class="p-20 text-center">
                    <p class="text-gray-400 italic">Data pendaftaran belum tersedia.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-8 flex flex-col md:flex-row items-center justify-between text-gray-500 text-sm gap-4">
            <p>&copy; 2026 SMK ISFI Banjarmasin. All rights reserved.</p>
            <div class="flex gap-4">
                <button onclick="window.print()" class="hover:text-blue-600 flex items-center gap-1 font-medium">
                    Cetak Halaman
                </button>
                <a href="index.php" class="hover:text-blue-600 font-medium tracking-wide">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</section>  