<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = $_POST['title'] ?? '';
    $penulis = $_POST['author'] ?? '';
    $ringkasan = nl2br($_POST['abstraksi'] ?? '');
    $isi = nl2br($_POST['content'] ?? '');
    $time = date("d M Y, H:i");

    $stmt = $conn->prepare("INSERT INTO articles (judul, penulis, ringkasan, content, waktu) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $judul, $penulis, $ringkasan, $isi, $time);

    if ($stmt->execute()) {
        echo "<h3 align='center'>Artikel berhasil ditambahkan</h3>";
        echo "<a href='tampil_articles.php'>Lihat Daftar Artikel</a>";
    } else {
        echo "<h3 align='center'>Gagal menambahkan artikel: {$stmt->error}</h3>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Akses langsung tidak diizinkan.";
}
?>