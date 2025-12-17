<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Register</h2>

<form method="POST" action="/register">
    @csrf

    <input type="text" name="name" placeholder="Nama" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>

    <select name="role" required>
        <option value="">-- Pilih Role --</option>
        <option value="merchant">Merchant</option>
        <option value="customer">Customer</option>
    </select><br><br>

    <button type="submit">Register</button>
</form>

<a href="/login">Login</a>

</body>
</html>
