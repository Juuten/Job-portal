<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'jobseeker') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil daftar pekerjaan
$stmt = $conn->prepare("SELECT * FROM jobs");
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Jobseeker - Job Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Dashboard Jobseeker</h2>
        <button class="btn btn-secondary theme-toggle" onclick="toggleTheme()">🌓</button>
    </div>

    <div class="mb-4">
        <a href="profile.php" class="btn btn-info">Lihat Profil</a>
    </div>

    <h3>Daftar Pekerjaan</h3>
    <div class="list-group">
        <?php while ($job = $result->fetch_assoc()): ?>
            <div class="list-group-item">
                <h5 class="mb-1"><?= htmlspecialchars($job['title']) ?></h5>
                <p class="mb-1"><?= htmlspecialchars($job['description']) ?></p>
                <p class="mb-1"><strong>Perusahaan:</strong> <?= htmlspecialchars($job['company']) ?></p>
                <p class="mb-1"><strong>Lokasi:</strong> <?= htmlspecialchars($job['location']) ?></p>
                <a href="apply.php?id=<?= $job['id'] ?>" class="btn btn-primary">Lamar Pekerjaan</a>
            </div>
        <?php endwhile; ?>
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
