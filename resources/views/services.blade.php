

<!DOCTYPE html>
<html>
<head>
    <title>Services</title>

    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
        body{background:#f9fafb;color:#111827}

        /* Navbar */
        .navbar{
            background:#1f2937;
            padding:15px 40px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        .logo{color:#fff;font-size:22px;font-weight:bold}
        .nav-links{list-style:none;display:flex;gap:25px}
        .nav-links a{color:#e5e7eb;text-decoration:none;font-size:15px}
        .nav-links a:hover{color:#fff}

        /* Page Header */
        .page-header{
            padding:70px 20px;
            text-align:center;
            background:linear-gradient(135deg,#1f2937,#111827);
            color:#fff;
        }

        /* Services Cards */
        .services{
            max-width:1100px;
            margin:60px auto;
            padding:0 20px;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
            gap:25px;
        }

        .service-card{
            background:#ffffff;
            padding:30px;
            border-radius:12px;
            box-shadow:0 10px 30px rgba(0,0,0,.08);
            transition:.3s;
        }

        .service-card:hover{
            transform:translateY(-8px);
        }

        .service-card h3{
            margin-bottom:10px;
            color:#1f2937;
        }

        .service-card p{
            color:#4b5563;
            font-size:15px;
        }

        .service-card a{
            display:inline-block;
            margin-top:15px;
            padding:10px 18px;
            background:#2563eb;
            color:#fff;
            text-decoration:none;
            border-radius:6px;
            font-size:14px;
        }

        /* Footer */
        .footer{
            background:#1f2937;
            color:#e5e7eb;
            text-align:center;
            padding:15px;
            font-size:14px;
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

<!-- Header -->
<div class="page-header">
    <h1>Our Services</h1>
    <p>Professional solutions tailored for your business</p>
</div>

<!-- Services -->
<div class="services">
    <div class="service-card">
        <h3>Laravel Development</h3>
        <p>Secure, scalable & maintainable web applications.</p>
        <a href="{{ route('contact') }}">Get Started</a>
    </div>

    <div class="service-card">
        <h3>Mobile Applications</h3>
        <p>High performance Android apps with clean UI.</p>
        <a href="{{ route('contact') }}">Get Started</a>
    </div>

    <div class="service-card">
        <h3>UI / UX Design</h3>
        <p>User-friendly interfaces with modern design.</p>
        <a href="{{ route('contact') }}">Get Started</a>
    </div>
</div>

<div class="footer">
    © 2026 MyWebsite | All Rights Reserved
</div>

</body>
</html>
