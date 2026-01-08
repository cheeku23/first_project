<!DOCTYPE html>
<html>
<head>
    <title>About</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
        body{background:#f9fafb}

        .navbar{
    background:#1f2937;
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    color:#fff;
    font-size:22px;
    font-weight:bold;
}

.nav-links{
    list-style:none;
    display:flex;
    gap:25px;
}

.nav-links a{
    color:#e5e7eb;
    text-decoration:none;
    font-size:15px;
}

.nav-links a:hover{
    color:#ffffff;
}

        .content{text-align:center;padding:60px}
        .stats{display:flex;justify-content:center;gap:30px;margin-top:40px}
        .box{
            background:#fff;
            padding:30px;
            width:200px;
            border-radius:10px;
            box-shadow:0 8px 20px rgba(0,0,0,.1)
        }
        .footer{background:#111827;color:#fff;text-align:center;padding:15px}
    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">MyWebsite</div>
    <ul class="nav-links">
        <li><a href="{{ route('new') }}">Home</a></li>
        <li><a href="{{ route('about') }}">About</a></li>
        <li><a href="{{ route('services') }}">Services</a></li>
        <li><a href="{{ route('contact') }}">Contact</a></li>
    </ul>
</div>


<div class="content">
    <h1>About Us</h1>
    <p>We create digital products with passion.</p>

    <div class="stats">
        <div class="box"><h2>5+</h2><p>Years Experience</p></div>
        <div class="box"><h2>100+</h2><p>Projects</p></div>
        <div class="box"><h2>50+</h2><p>Clients</p></div>
    </div>
</div>

<div class="footer">© 2026 MyWebsite</div>

</body>
</html>
