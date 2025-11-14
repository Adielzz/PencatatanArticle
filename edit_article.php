<?php
include "koneksi.php";

$id = $_GET['articleID'] ?? 0;
if (!$id) {
  die("ID artikel tidak ditemukan.");
}

$result = $conn->query("SELECT * FROM articles WHERE articleID = $id");
if (!$result || $result->num_rows == 0) {
  die("Artikel tidak ditemukan.");
}
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artikel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-slate-100 to-slate-300 min-h-screen flex font-sans text-gray-800">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-xl fixed inset-y-0 left-0 flex flex-col justify-between">
        <div>
            <div class="p-6 border-b border-gray-200">
                <h1 class="text-2xl font-bold text-cyan-600">Artikel Panel</h1>
                <p class="text-sm text-gray-400 mt-1">Modern Dashboard</p>
            </div>
            <nav class="p-4 space-y-3">
                <a href="index.php" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-cyan-50 transition">
                    <span>🏠</span> Dashboard
                </a>
                <a href="add_article.php"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-cyan-50 transition">
                    <span>➕</span> Tambah Artikel
                </a>
                <a href="#" class="flex items-center gap-2 px-3 py-2 rounded-lg bg-cyan-100 text-cyan-700 font-medium">
                    <span>✏️</span> Edit Artikel
                </a>
            </nav>
        </div>
        <div class="p-4 text-center text-sm text-gray-400 border-t border-gray-100">
            © <?= date("Y") ?> by Fahmi
        </div>
    </aside>

    <!-- Main -->
    <main class="flex-1 ml-64 p-10">
        <header class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-semibold text-gray-700">Edit Artikel</h2>
            <a href="index.php"
                class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-md text-gray-700 font-medium transition">←
                Kembali</a>
        </header>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-xl p-8 max-w-3xl mx-auto">
            <h3 class="text-xl font-semibold text-cyan-600 mb-6">Perbarui Artikel</h3>
            <form method="post" action="update_article.php" class="space-y-6">
                <input type="hidden" name="ID" value="<?= $row['articleID'] ?>">

                <div>
                    <label class="block text-gray-600 mb-1 font-medium">Judul Artikel</label>
                    <input type="text" name="title" required value="<?= htmlspecialchars($row['judul']) ?>"
                        class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none">
                </div>

                <div>
                    <label class="block text-gray-600 mb-1 font-medium">Penulis</label>
                    <input type="text" name="author" required value="<?= htmlspecialchars($row['penulis']) ?>"
                        class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none">
                </div>

                <div>
                    <label class="block text-gray-600 mb-1 font-medium">Ringkasan</label>
                    <textarea name="abstraksi" rows="4"
                        class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none"><?= htmlspecialchars($row['ringkasan']) ?></textarea>
                </div>

                <div>
                    <label class="block text-gray-600 mb-1 font-medium">Isi Artikel</label>
                    <textarea name="content" rows="8"
                        class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none"><?= htmlspecialchars($row['content']) ?></textarea>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="index.php"
                        class="px-5 py-2.5 bg-gray-200 hover:bg-gray-300 rounded-lg text-gray-700 font-medium transition">Batal</a>
                    <button type="submit"
                        class="px-5 py-2.5 bg-gradient-to-r from-cyan-500 to-blue-500 hover:opacity-90 text-white rounded-lg font-medium shadow-md transition">Simpan
                        Perubahan</button>
                </div>
            </form>
        </div>
    </main>
</body>

</html>