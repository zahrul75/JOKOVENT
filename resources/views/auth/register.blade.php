<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Jokovent - Pixel Edition</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
    <style>
        :root {
            --background-image-url: url("{{ asset('images/bg3.gif') }}");
            --pixel-font: 'Pixelify Sans', sans-serif;
        }

        body {
            font-family: var(--pixel-font);
            background-image: var(--background-image-url);
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #ffffff;
        }
        .container {
            display: flex;
            background-color: rgba(0, 0, 0, 0.5);
            border-radius: 0px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
            width: 700px;
            max-width: 90%;
            overflow: hidden;
        }
        .left-panel, .right-panel {
            flex: 1;
            padding: 30px;
            box-sizing: border-box;
        }
        .left-panel {
            background-color: rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-right: 1px solid rgba(255, 255, 255, 0.15);
            overflow-y: auto;
        }
         .right-panel {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .logo {
            width: 70px;
            height: 70px;
            border-radius: 0px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-color: #ffffff;
            border: 2px solid rgba(0,0,0,0.4);
        }

        .logo img {
            max-width: 100%;
            max-height: 100%;
            display: block;
            image-rendering: pixelated;
        }
        
        .instruction {
            font-size: 16px;
            color: #f0f0f0;
            text-align: center;
            margin-bottom: 15px;
            max-width: 100%;
            line-height: 1.3;
        }
        .instruction strong {
            color: #80d0ff;
        }


        .form-group {
            margin-bottom: 12px;
            width: 100%;
        }
        input[type="text"],
        input[type="password"],
        input[type="email"],
        input[type="tel"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 0px;
            box-sizing: border-box;
            font-size: 18px;
            font-family: var(--pixel-font);
            background-color: rgba(0, 0, 0, 0.3);
            color: #ffffff;
        }
        input[type="text"]::placeholder,
        input[type="password"]::placeholder,
        input[type="email"]::placeholder,
        input[type="tel"]::placeholder {
            color: rgba(255, 255, 255, 0.6);
            font-family: var(--pixel-font);
        }

        button[type="submit"] { /* Style tombol disamakan dengan login */
            width: 100%;
            padding: 12px 15px;
            background-color: rgba(0, 0, 0, 0.5); /* Latar belakang gelap transparan */
            color: #80d0ff; /* Warna teks biru muda */
            border: 2px solid #80d0ff; /* Border biru muda */
            border-radius: 0px;
            font-size: 20px;
            font-family: var(--pixel-font);
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
            letter-spacing: 1px;
        }
        button[type="submit"]:hover {
            background-color: rgba(20, 20, 20, 0.7); /* Latar hover sedikit lebih terang */
            border-color: #a0e0ff; /* Warna border hover lebih cerah */
            color: #a0e0ff; /* Warna teks hover lebih cerah */
        }
        .link {
            text-align: center;
            margin-top: 15px;
            font-size: 16px;
        }
        .link a {
            color: #80d0ff;
            text-decoration: none;
        }
        .link a:hover {
            text-decoration: underline;
            color: #a0e0ff;
        }
        .message {
            margin-bottom: 15px;
            padding: 8px 10px;
            border-radius: 0px;
            text-align: center;
            font-size: 16px;
            border-width: 2px;
            border-style: solid;
            width: 100%;
            box-sizing: border-box;
        }
        .message.success {
            background-color: rgba(0, 100, 0, 0.5);
            color: #a0ffa0;
            border-color: rgba(100, 255, 100, 0.7);
        }
        .message.error {
            background-color: rgba(100, 0, 0, 0.5);
            color: #ffa0a0;
            border-color: rgba(255, 100, 100, 0.7);
        }
        .message.error ul {
            list-style: none;
            padding: 0;
            margin: 0;
            text-align: left;
        }
        .message.error ul li {
            color: #ffa0a0;
            font-size: 1em;
            margin-top: 3px;
        }

        .tagline-content {
            padding: 20px;
        }
        .tagline-text {
            font-size: 28px;
            font-weight: bold;
            color: #ffffff;
            line-height: 1.2;
            text-shadow: 2px 2px 0px rgba(0,0,0,0.7);
            letter-spacing: 1px;
        }

    </style>
</head>
<body>
    <div class="container">
        <div class="left-panel">
            <div class="logo">
                <img src="{{ asset('images/jokovent.png') }}" alt="Jokovent Logo">
            </div>
            <p class="instruction">Untuk username, gunakan prefix <strong>PS</strong> untuk daftar sebagai Peserta dan <strong>PN</strong> untuk daftar sebagai Penyelenggara.</p>
            
            <form action="{{ route('register') }}" method="POST" style="width:100%; max-width:300px;">
                @csrf
                @if ($errors->any())
                    <div class="message error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="form-group">
                    <input type="text" name="username" placeholder="USERNAME (Contoh: PSJohn)" value="{{ old('username') }}" required autofocus>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="PASSWORD" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password_confirmation" placeholder="KONFIRMASI PASSWORD" required>
                </div>
                <div class="form-group">
                    <input type="text" name="nama" placeholder="NAMA LENGKAP" value="{{ old('nama') }}" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="EMAIL" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <input type="tel" name="no_telpon" placeholder="NOMOR TELEPON" value="{{ old('no_telpon') }}" required>
                </div>
                <div class="form-group">
                    <button type="submit">DAFTAR</button>
                </div>
            </form>
            <div class="link">
                Sudah punya akun? <a href="{{ route('login') }}">Login disini</a>
            </div>
        </div>
        <div class="right-panel">
            <div class="tagline-content">
                <h2 class="tagline-text">JURNAL ONLINE KELOLA EVENT</h2>
            </div>
        </div>
    </div>
</body>
</html>