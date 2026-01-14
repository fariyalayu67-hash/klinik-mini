<!DOCTYPE html>
<html>
<head>
    <title>Test Links</title>
</head>
<body>
    <h1>Simple Test Links</h1>

    <h2>Testing Simple Links:</h2>
    <p>
        <a href="/register">Ke Register (relative)</a>
    </p>
    <p>
        <a href="http://127.0.0.1:8000/register">Ke Register (absolute)</a>
    </p>
    <p>
        <a href="{{ route('auth.register-user') }}">Ke Register (route helper)</a>
    </p>

    <h2>Testing Forgot Password:</h2>
    <p>
        <a href="/forgot-password">Forgot Password (relative)</a>
    </p>
    <p>
        <a href="{{ route('password.request') }}">Forgot Password (route helper)</a>
    </p>

    <h2>Testing Admin Login:</h2>
    <p>
        <a href="/admin/login">Admin Login (relative)</a>
    </p>
    <p>
        <a href="{{ route('auth.login-admin') }}">Admin Login (route helper)</a>
    </p>

    <hr>
    <p>Kembali ke: <a href="{{ route('auth.login-user') }}">Login User</a></p>
</body>
</html>
