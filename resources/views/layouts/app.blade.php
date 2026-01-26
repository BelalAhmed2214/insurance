<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kazyon | Digital Verification System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --gosi-blue: #1d265f;
            --gosi-green: #3fb54f;
            --bg-light: #f4f7fa;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: #333;
        }

        .navbar {
            background-color: var(--gosi-blue) !important;
            border-bottom: 4px solid var(--gosi-green);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .main-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            background: #fff;
            border-top: 5px solid var(--gosi-blue);
        }

        .btn-primary {
            background-color: var(--gosi-blue);
            border: none;
            padding: 10px 25px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #151b45;
        }

        .btn-success {
            background-color: var(--gosi-green);
            border: none;
        }

        .text-primary {
            color: var(--gosi-blue) !important;
        }

        .text-success {
            color: var(--gosi-green) !important;
        }

        footer {
            font-size: 13px;
            color: #888;
            margin-top: 60px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark mb-5 d-print-none">
        <div class="container">
            <a class="navbar-brand" href="{{ route('clients.index') }}">
                <i class="bi bi-shield-check"></i> GOSI SECURITY
            </a>
            <div class="ms-auto">
                @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-outline-light px-3">SIGN OUT</button>
                </form>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <footer class="text-center pb-4 d-print-none">
        <hr class="container mb-4">
        &copy; {{ date('Y') }} GOSI CO. | DIGITAL SECURITY DIVISION
        <br>
        <small>OFFICIAL GOVERNMENTAL VERIFICATION GATEWAY</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>