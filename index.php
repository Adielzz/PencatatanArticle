<?php
include "koneksi.php";
$result = $conn->query("SELECT * FROM articles ORDER BY articleID DESC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Artikel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-slate-100 to-slate-300 min-h-screen flex font-sans text-gray-800">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-xl fixed inset-y-0 left-0 flex flex-col justify-between">
        <div>
            <div class="p-6 border-b border-gray-200">
                <h1 class="text-2xl font-bold text-cyan-600">Artikel Panel</h1>
                <p class="text-sm text-gray-400 mt-1">Modern Dashboard by Fahmi</p>
            </div>
            <nav class="p-4 space-y-3">
                <a href="index.php"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg bg-cyan-100 text-cyan-700 font-medium">
                    <span>🏠</span> Dashboard
                </a>
                <a href="add_article.php"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-cyan-50 transition">
                    <span>➕</span> Tambah Artikel
                </a>
            </nav>
        </div>
        <div class="p-4 text-center text-sm text-gray-400 border-t border-gray-100">
            © <?= date("Y") ?> by Fahmi
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 ml-64 p-10">
        <header class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-semibold text-gray-700">Dashboard Artikel</h2>
            <div class="flex items-center gap-3">
                <input type="text" placeholder="Cari artikel..."
                    class="px-3 py-2 rounded-lg border border-gray-300 focus:outline-none focus:border-cyan-500">
                <div
                    class="w-10 h-10 rounded-full bg-gradient-to-tr from-cyan-400 to-blue-500 flex items-center justify-center text-white font-bold shadow-md">
                    F</div>
            </div>
        </header>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="bg-gradient-to-r from-blue-500 to-indigo-500 text-white rounded-xl p-5 shadow-lg">
                <h3 class="text-sm opacity-80">Total Artikel</h3>
                <p class="text-3xl font-bold mt-2"><?= $result->num_rows ?></p>
            </div>
            <div class="bg-gradient-to-r from-teal-400 to-cyan-500 text-white rounded-xl p-5 shadow-lg">
                <h3 class="text-sm opacity-80">Penulis Unik</h3>
                <p class="text-3xl font-bold mt-2">
                    <?php 
          $unique = $conn->query("SELECT COUNT(DISTINCT penulis) as total FROM articles")->fetch_assoc();
          echo $unique['total'];
        ?>
                </p>
            </div>
            <div class="bg-gradient-to-r from-purple-400 to-pink-500 text-white rounded-xl p-5 shadow-lg">
                <h3 class="text-sm opacity-80">Artikel Terbaru</h3>
                <p class="text-lg font-semibold mt-2">
                    <?php 
          $last = $conn->query("SELECT judul FROM articles ORDER BY articleID DESC LIMIT 1")->fetch_assoc();
          echo $last ? htmlspecialchars($last['judul']) : 'Belum ada';
        ?>
                </p>
            </div>
            <div class="bg-gradient-to-r from-gray-700 to-gray-900 text-white rounded-xl p-5 shadow-lg">
                <h3 class="text-sm opacity-80">Tanggal Hari Ini</h3>
                <p class="text-2xl font-bold mt-2"><?= date("d M Y") ?></p>
            </div>
        </div>

        <!-- Tabel Artikel -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-700">Daftar Artikel</h3>
                <a href="add_article.php"
                    class="bg-cyan-500 hover:bg-cyan-600 text-white px-4 py-2 rounded-md transition">+ Tambah
                    Artikel</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse">
                    <thead class="bg-gray-100">
                        <tr class="text-left text-gray-600">
                            <th class="p-4">#</th>
                            <th class="p-4">Judul</th>
                            <th class="p-4">Penulis</th>
                            <th class="p-4">Waktu</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while ($row = $result->fetch_assoc()): ?>
                        <tr class="border-t border-gray-100 hover:bg-gray-50 transition">
                            <td class="p-4"><?= $no++ ?></td>
                            <td class="p-4 font-medium text-gray-800"><?= htmlspecialchars($row['judul']) ?></td>
                            <td class="p-4 text-gray-600"><?= htmlspecialchars($row['penulis']) ?></td>
                            <td class="p-4 text-gray-500"><?= $row['waktu'] ?></td>
                            <td class="p-4 text-center space-x-2">
                                <a href="edit_article.php?articleID=<?= $row['articleID'] ?>"
                                    class="text-blue-500 hover:text-blue-700 font-medium">Edit</a>
                                <a href="delete.php?articleID=<?= $row['articleID'] ?>"
                                    onclick="return confirm('Yakin ingin menghapus artikel ini?')"
                                    class="text-red-500 hover:text-red-700 font-medium">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>

</html>