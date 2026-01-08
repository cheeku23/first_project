<!DOCTYPE html>
<html>
<head>
    <title>Contact</title>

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

        /* Contact Box */
        .contact-box{
            max-width:450px;
            margin:60px auto;
            background:#ffffff;
            padding:35px;
            border-radius:12px;
            box-shadow:0 10px 30px rgba(0,0,0,.08);
        }

        .contact-box h2{
            margin-bottom:20px;
            text-align:center;
            color:#1f2937;
        }

        .contact-box input,
        .contact-box textarea{
            width:100%;
            padding:12px;
            margin-bottom:15px;
            border:1px solid #d1d5db;
            border-radius:6px;
            font-size:14px;
        }

        .contact-box button{
            width:100%;
            padding:12px;
            background:#2563eb;
            color:#fff;
            border:none;
            border-radius:6px;
            font-size:15px;
            cursor:pointer;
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
    <h1>Contact Us</h1>
    <p>Let’s discuss your next project</p>
</div>

<!-- Contact Form -->
<div class="contact-box">
    <h2>Send Message</h2>
    <input type="text" placeholder="Your Name">
    <input type="email" placeholder="Email Address">
    <textarea rows="4" placeholder="Your Message"></textarea>
    <button>Send Message</button>
</div>

<div class="footer">
    © 2026 MyWebsite | All Rights Reserved
</div>

</body>
</html>
