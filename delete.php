<?php
include "koneksi.php";

$id = $_GET['articleID'] ?? 0;
if (!$id) {
    die("ID artikel tidak ditemukan.");
}

$stmt = $conn->prepare("DELETE FROM articles WHERE articleID = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "Artikel berhasil dihapus<br>";
    echo "<a href='tampil_articles.php'>Kembali ke List</a>";
} else {
    echo "Gagal menghapus artikel: {$stmt->error}";
}

$stmt->close();
$conn->close();
?>