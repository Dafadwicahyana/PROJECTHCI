<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=800') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(200, 80, 80, 0.45);
        }

        .card {
            position: relative;
            z-index: 1;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(8px);
            border-radius: 16px;
            padding: 40px 32px;
            width: 320px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
        }

        .logo {
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto 20px auto;
    width: 100%;
}
        .error {
            background: rgba(231,76,60,0.8);
            color: white;
            padding: 8px;
            border-radius: 8px;
            margin-bottom: 12px;
            font-size: 13px;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            margin-bottom: 14px;
            border: none;
            border-radius: 8px;
            background: rgba(255,255,255,0.5);
            font-size: 14px;
            outline: none;
            color: #333;
        }

        input::placeholder { color: #777; }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .btn-signup {
            width: 100%;
            padding: 12px;
            background: #2980b9;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            letter-spacing: 1px;
            text-decoration: none;
            display: block;
        }

        .btn-login:hover { background: #219a52; }
        .btn-signup:hover { background: #2471a3; }
    </style>
</head>
<body>
    <div class="overlay"></div>
    <div class="card">
       <!-- Ganti bagian logo dengan ini -->
<div class="logo">
  <svg width="140" height="140" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
    <circle cx="200" cy="200" r="195" fill="#8B0000"/>
    <circle cx="200" cy="200" r="188" fill="none" stroke="#C8A84B" stroke-width="3"/>
    <circle cx="200" cy="200" r="178" fill="none" stroke="#C8A84B" stroke-width="1"/>
    <defs>
      <path id="topArc2" d="M 38,200 A 162,162 0 0,1 362,200"/>
      <path id="bottomArc2" d="M 52,240 A 158,158 0 0,0 348,240"/>
    </defs>
    <text font-family="Georgia, serif" font-size="23" font-weight="bold" fill="#C8A84B" letter-spacing="7">
      <textPath href="#topArc2" startOffset="50%" text-anchor="middle">PERPUSTAKAAN</textPath>
    </text>
    <text font-family="Georgia, serif" font-size="13.5" font-weight="bold" fill="#C8A84B" letter-spacing="1.5">
      <textPath href="#bottomArc2" startOffset="50%" text-anchor="middle">INSTITUT BISNIS DAN TEKNOLOGI INDONESIA</textPath>
    </text>
    <polygon points="200,68 205,82 220,82 208,91 213,105 200,96 187,105 192,91 180,82 195,82" fill="#C8A84B"/>
    <rect x="118" y="148" width="22" height="68" rx="2" fill="#C8A84B"/>
    <rect x="120" y="150" width="18" height="64" rx="1" fill="#7a0000"/>
    <rect x="121" y="150" width="2.5" height="64" fill="#C8A84B"/>
    <path d="M 148,140 Q 200,128 252,140 L 255,215 Q 200,205 145,215 Z" fill="#C8A84B"/>
    <line x1="200" y1="133" x2="200" y2="215" stroke="#8B0000" stroke-width="2"/>
    <line x1="155" y1="155" x2="197" y2="150" stroke="#7a0000" stroke-width="1.2" opacity="0.8"/>
    <line x1="155" y1="163" x2="197" y2="159" stroke="#7a0000" stroke-width="1.2" opacity="0.8"/>
    <line x1="155" y1="171" x2="197" y2="168" stroke="#7a0000" stroke-width="1.2" opacity="0.8"/>
    <line x1="155" y1="179" x2="197" y2="177" stroke="#7a0000" stroke-width="1.2" opacity="0.8"/>
    <line x1="155" y1="187" x2="197" y2="186" stroke="#7a0000" stroke-width="1.2" opacity="0.8"/>
    <line x1="155" y1="195" x2="197" y2="195" stroke="#7a0000" stroke-width="1.2" opacity="0.8"/>
    <line x1="203" y1="150" x2="245" y2="155" stroke="#7a0000" stroke-width="1.2" opacity="0.8"/>
    <line x1="203" y1="159" x2="245" y2="163" stroke="#7a0000" stroke-width="1.2" opacity="0.8"/>
    <line x1="203" y1="168" x2="245" y2="171" stroke="#7a0000" stroke-width="1.2" opacity="0.8"/>
    <line x1="203" y1="177" x2="245" y2="179" stroke="#7a0000" stroke-width="1.2" opacity="0.8"/>
    <line x1="203" y1="186" x2="245" y2="187" stroke="#7a0000" stroke-width="1.2" opacity="0.8"/>
    <line x1="203" y1="195" x2="245" y2="195" stroke="#7a0000" stroke-width="1.2" opacity="0.8"/>
    <rect x="260" y="148" width="22" height="68" rx="2" fill="#C8A84B"/>
    <rect x="262" y="150" width="18" height="64" rx="1" fill="#7a0000"/>
    <rect x="277" y="150" width="2.5" height="64" fill="#C8A84B"/>
    <circle cx="200" cy="232" r="7" fill="none" stroke="#C8A84B" stroke-width="1.8"/>
    <line x1="200" y1="225" x2="200" y2="218" stroke="#C8A84B" stroke-width="1.5"/>
    <line x1="207" y1="232" x2="220" y2="232" stroke="#C8A84B" stroke-width="1.5"/>
    <circle cx="224" cy="232" r="3.5" fill="#C8A84B"/>
    <line x1="193" y1="232" x2="180" y2="232" stroke="#C8A84B" stroke-width="1.5"/>
    <circle cx="176" cy="232" r="3.5" fill="#C8A84B"/>
    <text x="200" y="268" text-anchor="middle" font-family="Georgia, serif" font-size="26" font-weight="bold" fill="#C8A84B" letter-spacing="5">INSTIKI</text>
  </svg>
</div>

        @if(session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login.proses') }}">
            @csrf
            <input type="text" name="username" placeholder="Username" value="{{ old('username') }}" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn-login">LOGIN</button>
        </form>
        <a href="{{ route('signup') }}" class="btn-signup">SIGN UP</a>
    </div>
</body>
</html>