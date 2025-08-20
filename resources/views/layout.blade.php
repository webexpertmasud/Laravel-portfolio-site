<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio - @yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* General Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7f9;
            color: #333;
        }

        a {
            text-decoration: none;
        }

        /* Navbar */
        header {
            background: #007bff;
            padding: 15px 0;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        header h2 {
            color: #fff;
            font-weight: bold;
            margin: 0;
        }
        header nav a {
            color: #fff;
            margin: 0 15px;
            font-weight: 500;
            transition: 0.3s;
        }
        header nav a:hover {
            color: #ffd700;
        }

        /* Container / Section */
        .container {
            padding: 60px 15px;
        }
        h1 {
            font-weight: 700;
            margin-bottom: 20px;
        }
        p.lead {
            font-size: 1.2rem;
            color: #555;
        }

        /* Buttons */
        .btn-primary {
            background: #007bff;
            border: none;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background: #0056b3;
        }

        /* Footer */
        footer {
            background: #343a40;
            color: #fff;
            padding: 20px 0;
            text-align: center;
            margin-top: 40px;
        }

        /* Projects / Blog Cards */
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }

        /* Contact Form */
        form input, form textarea {
            border-radius: 5px;
            border: 1px solid #ccc;
            padding: 10px;
            width: 100%;
            margin-bottom: 15px;
            transition: 0.3s;
        }
        form input:focus, form textarea:focus {
            border-color: #007bff;
            outline: none;
        }
        form button {
            border-radius: 5px;
        }

        /* Responsive spacing */
        @media (max-width: 768px) {
            header nav {
                text-align: center;
                margin-top: 10px;
            }
            header nav a {
                display: inline-block;
                margin: 5px 10px;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <header>
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
            <h2>My Portfolio</h2>
            <nav>
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/about') }}">About</a>
                <a href="{{ url('/projects') }}">Projects</a>
                <a href="{{ url('/blog') }}">Blog</a>
                <a href="{{ url('/contact') }}">Contact</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <div class="container">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer>
        <p>© {{ date('Y') }} My Portfolio | All Rights Reserved</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
