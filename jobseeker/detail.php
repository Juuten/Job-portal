<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'jobseeker') {
    header("Location: ../auth/login.php");
    exit;
}

// Cek apakah ID pekerjaan ada di URL
if (isset($_GET['id'])) {
    $job_id = $_GET['id'];

    // Ambil data pekerjaan berdasarkan ID
    $stmt = $conn->prepare("SELECT * FROM jobs WHERE id = ?");
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $job = $result->fetch_assoc();

    // Jika pekerjaan tidak ditemukan, arahkan ke halaman dashboard
    if (!$job) {
        header("Location: dashboard.php");
        exit;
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
    <title>Detail Pekerjaan - Job Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Detail Pekerjaan</h2>
        <button class="btn btn-secondary theme-toggle" onclick="toggleTheme()">🌓</button>
    </div>

    <h3><?= htmlspecialchars($job['title']) ?></h3>
    <p><strong>Perusahaan:</strong> <?= htmlspecialchars($job['company']) ?></p>
    <p><strong>Lokasi:</strong> <?= htmlspecialchars($job['location']) ?></p>
    <p><strong>Gaji:</strong> <?= htmlspecialchars($job['salary']) ?></p>
    <p><strong>Deskripsi Pekerjaan:</strong> <?= nl2br(htmlspecialchars($job['description'])) ?></p>

    <form action="apply_job.php?id=<?= $job['id'] ?>" method="GET">
        <button type="submit" class="btn btn-primary">Lamar Pekerjaan</button>
    </form>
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
