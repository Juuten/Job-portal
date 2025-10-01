<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'jobseeker') {
    header("Location: ../auth/login.php");
    exit;
}

// Cek apakah ID pekerjaan ada
if (isset($_GET['id'])) {
    $job_id = $_GET['id'];

    // Ambil detail pekerjaan berdasarkan ID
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

    // Fungsi untuk upload file PDF
    function uploadPDF($fileInputName) {
        $allowedExts = ['pdf'];
        $file = $_FILES[$fileInputName];
        $filename = $file['name'];
        $fileTmpName = $file['tmp_name'];
        $fileSize = $file['size'];
        $fileError = $file['error'];

        // Ekstensi file
        $fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        // Validasi file
        if ($fileError === 0) {
            if (in_array($fileExt, $allowedExts)) {
                if ($fileSize <= 5000000) { // Maksimal 5MB
                    $newFilename = uniqid('', true) . '.' . $fileExt;
                    $uploadDir = '../uploads/cvs/';
                    if (move_uploaded_file($fileTmpName, $uploadDir . $newFilename)) {
                        return ['success' => true, 'filename' => $newFilename];
                    } else {
                        return ['success' => false, 'message' => 'Terjadi kesalahan saat mengupload file.'];
                    }
                } else {
                    return ['success' => false, 'message' => 'Ukuran file terlalu besar. Maksimal 5MB.'];
                }
            } else {
                return ['success' => false, 'message' => 'Hanya file PDF yang diperbolehkan.'];
            }
        } else {
            return ['success' => false, 'message' => 'Terjadi kesalahan saat mengupload file.'];
        }
    }

    // Proses pengajuan lamaran
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $user_id = $_SESSION['user']['id'];

        // Upload file PDF
        $upload = uploadPDF('cv');
        if ($upload['success']) {
            $cv_filename = $upload['filename'];

            // Insert lamaran ke database dengan filename PDF
            $stmt = $conn->prepare("INSERT INTO applications (job_id, user_id, cv_filename) VALUES (?, ?, ?)");
            $stmt->bind_param("iis", $job_id, $user_id, $cv_filename);

            if ($stmt->execute()) {
                $message = "Lamaran Anda berhasil dikirim!";
            } else {
                $message = "Terjadi kesalahan saat menyimpan data.";
            }
        } else {
            $message = $upload['message'];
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
    <title>Lamar Pekerjaan - Job Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Lamar Pekerjaan</h2>
        <button class="btn btn-secondary theme-toggle" onclick="toggleTheme()">🌓</button>
    </div>

    <h3><?= htmlspecialchars($job['title']) ?></h3>
    <p><strong>Perusahaan:</strong> <?= htmlspecialchars($job['company']) ?></p>
    <p><strong>Deskripsi:</strong> <?= htmlspecialchars($job['description']) ?></p>

    <?php if (isset($message)): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
        <div class="mb-3">
            <!-- Tombol untuk upload file PDF -->
            <input type="file" name="cv" accept="application/pdf" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Upload PDF dan Lamar</button>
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
