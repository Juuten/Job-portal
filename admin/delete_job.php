<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_GET['id'])) {
    $job_id = $_GET['id'];

    // Ambil data pekerjaan berdasarkan id
    $stmt = $conn->prepare("SELECT * FROM jobs WHERE id = ?");
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $job = $result->fetch_assoc();

    // Jika pekerjaan tidak ditemukan
    if (!$job) {
        header("Location: dashboard.php");
        exit;
    }

    // Hapus pekerjaan jika konfirmasi diberikan
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $stmt = $conn->prepare("DELETE FROM jobs WHERE id = ?");
        $stmt->bind_param("i", $job_id);

        if ($stmt->execute()) {
            header("Location: dashboard.php");
            exit;
        } else {
            $message = "Terjadi kesalahan, coba lagi.";
        }
    }
} else {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Hapus Pekerjaan - Job Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Hapus Pekerjaan</h2>
        <button class="btn btn-secondary theme-toggle" onclick="toggleTheme()">🌓</button>
    </div>

    <?php if (isset($message)): ?>
        <div class="alert alert-danger"><?= $message ?></div>
    <?php endif; ?>

    <div class="card p-4 shadow-sm">
        <h5 class="card-title">Apakah Anda yakin ingin menghapus pekerjaan berikut?</h5>
        <p><strong>Judul:</strong> <?= htmlspecialchars($job['title']) ?></p>
        <p><strong>Deskripsi:</strong> <?= htmlspecialchars($job['description']) ?></p>
        <p><strong>Perusahaan:</strong> <?= htmlspecialchars($job['company']) ?></p>
        <p><strong>Lokasi:</strong> <?= htmlspecialchars($job['location']) ?></p>

        <form method="POST" class="mt-4">
            <button type="submit" class="btn btn-danger">Hapus Pekerjaan</button>
            <a href="dashboard.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
function toggleTheme() {
    const html = document.documentElement;
    const current = html.getAttribute('data-bs-theme');
    const newTheme = current === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-bs-theme', newTheme);
    localStorage.setItem('theme', newTheme);
}

window.onload = () => {
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-bs-theme', savedTheme);
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
