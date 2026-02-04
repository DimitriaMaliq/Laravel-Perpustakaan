<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Aplikasi Perpustakaan')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f9ff;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background-color: #e8f1ff;
        }

        .navbar-brand {
            font-weight: 600;
            color: #2563eb;
        }

        .container-app {
            margin-top: 30px;
        }

        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 8px 20px rgba(37,99,235,0.08);
        }

        .btn-primary {
            background-color: #60a5fa;
            border: none;
        }

        .btn-primary:hover {
            background-color: #3b82f6;
        }

        .table thead {
            background-color: #dbeafe;
        }

</style>
</head>
<body>

<nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="/">Perpustakaan</a>
    </div>
</nav>

<div class="container container-app">
    <div class="mb-4">
        <h4 class="text-primary">@yield('header')</h4>
    </div>

    @yield('content')
</div>

</body>
</html>
