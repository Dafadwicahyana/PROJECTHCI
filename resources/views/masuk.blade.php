<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Silahkan Masuk</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=800') center/cover no-repeat;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.3);
        }

        .content {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        h2 {
            color: white;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 30px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }

        .btn-getin {
            padding: 16px 48px;
            background: #1abc9c;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            letter-spacing: 2px;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(26,188,156,0.5);
        }

        .btn-getin:hover { background: #17a589; }
    </style>
</head>
<body>
    <div class="overlay"></div>
    <div class="content">
        <h2>SILAHKAN MASUK</h2>
        <a href="{{ route('login') }}" class="btn-getin">GET IN</a>
    </div>
</body>
</html>