<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['ID'] ?? 0;
    $title = $_POST['title'] ?? '';
    $author = $_POST['author'] ?? '';
    $ringkasan = nl2br($_POST['abstraksi'] ?? '');
    $content = nl2br($_POST['content'] ?? '');
    $time = date("d M Y, H:i");

    $stmt = $conn->prepare("UPDATE articles SET judul=?, penulis=?, ringkasan=?, content=?, waktu=? WHERE articleID=?");
    $stmt->bind_param("sssssi", $title, $author, $ringkasan, $content, $time, $id);

    if ($stmt->execute()) {
        echo "Artikel berhasil diperbarui<br>";
        echo "<a href='index.php'>Kembali ke List</a>";
    } else {
        echo "Gagal memperbarui artikel: {$stmt->error}";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Akses langsung tidak diizinkan.";
}
?>