<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Smart Restaurant')</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<header class="header">
    <h1>Smart Restaurant</h1>

    <nav>
        @auth
            <a href="/admin/menu">Menu</a>
            <a href="/admin/orders">Orders</a>
            <form action="/logout" method="POST" style="display:inline;">
                @csrf
                <button>Logout</button>
            </form>
        @endauth
    </nav>
</header>

<div class="container">
    @yield('content')
</div>

<footer class="footer">
    <p>© Smart Restaurant System</p>
</footer>

</body>
</html>
