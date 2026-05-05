<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            background: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=800') center/cover no-repeat;
            display: flex; align-items: center; justify-content: center;
        }
        .overlay { position: fixed; inset: 0; background: rgba(200,80,80,0.45); }
        .card {
            position: relative; z-index: 1;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(8px);
            border-radius: 16px; padding: 40px 32px;
            width: 320px; text-align: center;
        }
        h2 { color: white; margin-bottom: 20px; }
        input {
            width: 100%; padding: 12px 16px; margin-bottom: 14px;
            border: none; border-radius: 8px;
            background: rgba(255,255,255,0.5); font-size: 14px; outline: none;
        }
        .btn { width: 100%; padding: 12px; background: #27ae60; color: white;
            border: none; border-radius: 8px; font-size: 15px; font-weight: bold;
            cursor: pointer; }
    </style>
</head>
<body>
    <div class="overlay"></div>
    <div class="card">
        <h2>DAFTAR AKUN</h2>
        <form>
            @csrf
            <input type="text" placeholder="Nama Lengkap" required>
            <input type="text" placeholder="Username" required>
            <input type="password" placeholder="Password" required>
            <button type="submit" class="btn">DAFTAR</button>
        </form>
    </div>
</body>
</html>