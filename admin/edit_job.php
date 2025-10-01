<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$message = '';
$job = null;

// Cek apakah id pekerjaan diterima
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

    // Proses update jika form disubmit
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $title       = $_POST['title'];
        $description = $_POST['description'];
        $company     = $_POST['company'];
        $location    = $_POST['location'];

        // Update pekerjaan di database
        $stmt = $conn->prepare("UPDATE jobs SET title = ?, description = ?, company = ?, location = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $title, $description, $company, $location, $job_id);

        if ($stmt->execute()) {
            $message = "Pekerjaan berhasil diperbarui!";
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
    <title>Edit Pekerjaan - Job Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Edit Pekerjaan</h2>
        <button class="btn btn-secondary theme-toggle" onclick="toggleTheme()">🌓</button>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label for="title" class="form-label">Judul Pekerjaan</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($job['title']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi Pekerjaan</label>
            <textarea name="description" class="form-control" rows="5" required><?= htmlspecialchars($job['description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label for="company" class="form-label">Perusahaan</label>
            <input type="text" name="company" class="form-control" value="<?= htmlspecialchars($job['company']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="location" class="form-label">Lokasi</label>
            <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($job['location']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Perbarui Pekerjaan</button>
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
