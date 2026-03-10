<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Krishna’s Designer | Custom Ethnic Couture</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header class="navbar">
    <div class="logo">Krishna’s Designer</div>
    <nav>
        <ul>
            <li><a href="/">Home</a></li>
            <li><a href="#">Designs</a></li>
            <li><a href="#">Customize</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
    </nav>
</header>

@yield('content')

<footer>
    <p>© {{ date('Y') }} Krishna’s Designer | All Rights Reserved</p>
</footer>

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>