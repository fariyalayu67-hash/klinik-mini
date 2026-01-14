<!DOCTYPE html>
<html>
<head>
    <title>Test</title>
</head>
<body>
    <h1>Generated Links:</h1>
    <p>Register: {{ route('auth.register-user') }}</p>
    <p>Forgot: {{ route('password.request') }}</p>
    <p>Admin: {{ route('auth.login-admin') }}</p>
</body>
</html>
