<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Klinik Mini</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f0f0; padding: 20px; }
        .container { max-width: 400px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; margin-bottom: 30px; color: #333; }
        form { margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input { width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 4px; font-size: 14px; }
        input:focus { outline: none; border-color: #007bff; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
        button:hover { background: #0056b3; }
        .links { text-align: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; }
        .links a { display: inline-block; margin: 10px 5px; padding: 10px 20px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: #007bff; transition: 0.3s; }
        .links a:hover { background: #e9e9e9; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏥 Klinik Mini</h1>
        <h2 style="text-align: center; font-size: 18px; margin-bottom: 20px;">Login Pasien</h2>

        <form method="POST" action="/login">
            @csrf
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>

        <div class="links">
            <p><strong>Pilihan lain:</strong></p>
            <a href="/register">Daftar User</a>
            <a href="/forgot-password">Lupa Password</a>
            <a href="/admin/login">Login Admin</a>
        </div>
    </div>
</body>
</html>
