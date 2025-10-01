<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Job Portal')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            transition: background-color 0.3s ease, color 0.3s ease;
            min-height: 100vh;
        }
        .card {
            border-radius: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        form input, form select, form textarea {
            border-radius: 0.5rem !important;
        }
        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
        }
        button.theme-toggle {
            font-size: 1.2rem;
            padding: 0.25rem 0.6rem;
        }
        .alert {
            font-size: 0.95rem;
            border-radius: 0.5rem;
        }
        [data-bs-theme="dark"] body {
            background-color: #121212;
            color: #e0e0e0;
        }
        [data-bs-theme="dark"] .card {
            background-color: #1e1e1e;
            border-color: #333;
        }
        [data-bs-theme="dark"] .form-control {
            background-color: #2b2b2b;
            color: #fff;
            border-color: #444;
        }
        [data-bs-theme="dark"] .form-select {
            background-color: #2b2b2b;
            color: #fff;
            border-color: #444;
        }
        [data-bs-theme="dark"] .btn-primary {
            background-color: #2979ff;
        }
        [data-bs-theme="dark"] .alert {
            background-color: #2b2b2b;
            color: #fff;
            border-color: #444;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        @yield('content')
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
