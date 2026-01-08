<!DOCTYPE html>
<html>

<head>
    <title>Home</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif
        }

        body {
            background: #f9fafb;
            color: #111827
        }

        /* Navbar */
        .navbar {
            background: #1f2937;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: #fff;
            font-size: 22px;
            font-weight: bold
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 25px
        }

        .nav-links a {
            color: #e5e7eb;
            text-decoration: none
        }

        .nav-links a:hover {
            color: #fff
        }

        /* Hero */
        .hero {
            padding: 80px 20px;
            text-align: center;
            background: linear-gradient(135deg, #1f2937, #111827);
            color: #fff;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 10px
        }

        .hero p {
            color: #d1d5db;
            font-size: 18px
        }

        /* Flash Cards */
        .cards {
            max-width: 1100px;
            margin: 60px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .card {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
            text-decoration: none;
            color: #111827;
            transition: .3s;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, .12);
        }

        .card h3 {
            margin-bottom: 10px;
            color: #1f2937;
        }

        .card p {
            color: #4b5563;
            font-size: 15px;
            line-height: 1.6;
        }

        .card span {
            display: inline-block;
            margin-top: 15px;
            color: #1f2937;
            font-size: 14px;
            font-weight: bold;
        }

        /* Footer */
        .footer {
            background: #1f2937;
            color: #e5e7eb;
            text-align: center;
            padding: 15px;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <div class="navbar">
        <div class="logo">MyWebsite</div>
        <ul class="nav-links">
            <li><a href="{{ route('new') }}">Home</a></li>
            <li><a href="{{ route('about') }}">About</a></li>
            <li><a href="{{ route('services') }}">Services</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
    </div>

    <!-- Hero -->
    <div class="hero">
        <h1>Modern Web Solutions</h1>
        <p>Click any card to explore our services</p>
    </div>

    <!-- Flash Cards (Clickable) -->
    <div class="cards">

        <a href="{{ route('services') }}" class="card">
            <h3>Laravel Development</h3>
            <p>
                Secure, scalable and maintainable web applications
                built with modern Laravel architecture.
            </p>
            <span>Explore Services →</span>
        </a>

        <a href="{{ route('services') }}" class="card">
            <h3>Mobile Applications</h3>
            <p>
                High-performance Android applications with clean UI
                and smooth user experience.
            </p>
            <span>Explore Services →</span>
        </a>

        <a href="{{ route('contact') }}" class="card">
            <h3>Start Your Project</h3>
            <p>
                Have an idea? Let’s discuss your project and turn
                your vision into reality.
            </p>
            <span>Contact Us →</span>
        </a>

    </div>

    <!-- Footer -->
    <div class="footer">
        © 2026 MyWebsite | All Rights Reserved
    </div>

</body>

</html>