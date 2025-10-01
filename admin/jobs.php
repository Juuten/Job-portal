<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$result = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lowongan Pekerjaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h2>Daftar Lowongan</h2>
    <a href="create_job.php">+ Tambah Lowongan</a>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Judul</th>
            <th>Perusahaan</th>
            <th>Lokasi</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) : ?>
        <tr>
            <td><?= $row['title'] ?></td>
            <td><?= $row['company'] ?></td>
            <td><?= $row['location'] ?></td>
            <td>
                <a href="edit_job.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="delete_job.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus lowongan ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
