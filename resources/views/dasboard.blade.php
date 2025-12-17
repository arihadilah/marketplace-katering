<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Dashboard</h2>

<p>Halo, {{ auth()->user()->name }}</p>
<p>Role: {{ auth()->user()->role }}</p>

@if(auth()->user()->role === 'merchant')
    <p><b>Menu Merchant</b></p>
    <a href="/menus">Kelola Menu</a>
@endif

@if(auth()->user()->role === 'customer')
    <p><b>Menu Customer</b></p>
    <a href="/orders">Cari & Pesan Katering</a>
@endif

<form method="POST" action="/logout">
    @csrf
    <button type="submit">Logout</button>
</form>

</body>
</html>
