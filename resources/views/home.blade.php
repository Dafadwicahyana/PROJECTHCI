<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

       body   {
        background: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=1200') center/cover no-repeat fixed;
        font-family: 'Segoe UI', sans-serif;
        min-height: 100vh;
        padding-bottom: 70px;
        position: relative;
}

        body::before {
         content: '';
         position: fixed;
         inset: 0;
         background: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=1200') center/cover no-repeat;
         filter: blur(3px) brightness(0.4);
         z-index: -1;
}

        header {
            background: #aa2f21;
            color: white;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        header h1 {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 1px;
            flex: 1;
        }

        .btn-logout {
            background: white;
            color: #c0392b;
            padding: 7px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }

        .btn-logout:hover { background: #f0f0f0; }

        .content {
            padding: 16px;
            max-width: 600px;
            margin: 0 auto;
        }

        .kategori {
            margin-bottom: 24px;
        }

        .kategori h2 {
            font-size: 15px;
            font-weight: bold;
            color: #dfd9d9;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-left: 4px solid #e7e3e3;
            padding-left: 10px;
        }

        .buku-list {
            display: flex;
            gap: 14px;
            overflow-x: auto;
            padding-bottom: 8px;
            scrollbar-width: thin;
        }

        .buku-list::-webkit-scrollbar {
            height: 4px;
        }

        .buku-list::-webkit-scrollbar-thumb {
            background: #be3f31;
            border-radius: 4px;
        }

        .buku-item {
            flex-shrink: 0;
            text-align: center;
            width: 90px;
        }

        .buku-item img {
            width: 90px;
            height: 120px;
            border-radius: 6px;
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0,0,0,0.25);
            background-color: #c0392b;
            display: block;
        }

        .cover-fallback {
            width: 90px;
            height: 120px;
            background: linear-gradient(135deg, #c0392b, #8B0000);
            border-radius: 6px;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 8px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.25);
        }

        .cover-fallback span {
            color: white;
            font-size: 11px;
            font-weight: bold;
        }

        .buku-item p {
            font-size: 11px;
            margin-top: 6px;
            color: #f1ecec;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            width: 90px;
        }

        nav {
            position: fixed;
            bottom: 0;
            width: 100%;
            background: white;
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            z-index: 100;
        }

        nav a {
            text-decoration: none;
            color: #888;
            font-size: 12px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
        }

        nav a.active { color: #c0392b; }
    </style>
</head>
<body>

    <header>
        <svg width="40" height="40" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
            <circle cx="200" cy="200" r="195" fill="#7a0000"/>
            <circle cx="200" cy="200" r="188" fill="none" stroke="#C8A84B" stroke-width="3"/>
            <circle cx="200" cy="200" r="178" fill="none" stroke="#C8A84B" stroke-width="1"/>
            <defs>
                <path id="topArcH" d="M 38,200 A 162,162 0 0,1 362,200"/>
                <path id="bottomArcH" d="M 52,240 A 158,158 0 0,0 348,240"/>
            </defs>
            <text font-family="Georgia,serif" font-size="23" font-weight="bold" fill="#C8A84B" letter-spacing="7">
                <textPath href="#topArcH" startOffset="50%" text-anchor="middle">PERPUSTAKAAN</textPath>
            </text>
            <text font-family="Georgia,serif" font-size="13.5" font-weight="bold" fill="#C8A84B" letter-spacing="1.5">
                <textPath href="#bottomArcH" startOffset="50%" text-anchor="middle">INSTITUT BISNIS DAN TEKNOLOGI INDONESIA</textPath>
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
            <line x1="203" y1="150" x2="245" y2="155" stroke="#7a0000" stroke-width="1.2" opacity="0.8"/>
            <line x1="203" y1="159" x2="245" y2="163" stroke="#7a0000" stroke-width="1.2" opacity="0.8"/>
            <line x1="203" y1="168" x2="245" y2="171" stroke="#7a0000" stroke-width="1.2" opacity="0.8"/>
            <rect x="260" y="148" width="22" height="68" rx="2" fill="#C8A84B"/>
            <rect x="262" y="150" width="18" height="64" rx="1" fill="#7a0000"/>
            <rect x="277" y="150" width="2.5" height="64" fill="#C8A84B"/>
            <circle cx="200" cy="232" r="7" fill="none" stroke="#C8A84B" stroke-width="1.8"/>
            <line x1="200" y1="225" x2="200" y2="218" stroke="#C8A84B" stroke-width="1.5"/>
            <line x1="207" y1="232" x2="220" y2="232" stroke="#C8A84B" stroke-width="1.5"/>
            <circle cx="224" cy="232" r="3.5" fill="#C8A84B"/>
            <line x1="193" y1="232" x2="180" y2="232" stroke="#C8A84B" stroke-width="1.5"/>
            <circle cx="176" cy="232" r="3.5" fill="#C8A84B"/>
            <text x="200" y="268" text-anchor="middle" font-family="Georgia,serif" font-size="26" font-weight="bold" fill="#C8A84B" letter-spacing="5">INSTIKI</text>
        </svg>
        <h1>PERPUSTAKAAN DIGITAL</h1>
        <a href="{{ route('logout') }}" class="btn-logout">LOGOUT</a>
    </header>

    <div class="content">
        @foreach($buku as $kategori => $daftarBuku)
        <div class="kategori">
            <h2>{{ $kategori }}</h2>
            <div class="buku-list">
                @foreach($daftarBuku as $b)
                <div class="buku-item">
                    <img src="{{ $b['cover'] }}"
                         alt="{{ $b['judul'] }}"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                    <div class="cover-fallback">
                        <span>{{ $b['judul'] }}</span>
                    </div>
                    <p>{{ $b['judul'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>

    <nav>
        <a href="{{ route('home') }}" class="active">🏠 Home</a>
        <a href="#">📚 Buku</a>
        <a href="#">👤 Profil</a>
    </nav>

</body>
</html>