<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | Tanya DIVA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, Arial, sans-serif; }
        body {
            min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;
            background:
                radial-gradient(circle at 15% 20%, #cfe0ff 0, transparent 40%),
                radial-gradient(circle at 85% 80%, #ffe9c7 0, transparent 40%),
                #FFF8EC;
        }
        .card {
            width: 100%; max-width: 420px; background: #fff; border-radius: 24px; padding: 32px 36px 36px;
            box-shadow: 0 20px 50px rgba(47, 91, 183, .15);
        }
        .logo { text-align: center; margin-bottom: 12px; }
        .logo img { width: 170px; height: auto; display: inline-block; border-radius: 28px; }
        h1 { text-align: center; font-size: 22px; color: #1e3a8a; }
        .sub { text-align: center; color: #6b7280; font-size: 14px; margin: 6px 0 26px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }
        .field { position: relative; margin-bottom: 18px; }
        .field input[type=email], .field input[type=password], .field input[type=text] {
            width: 100%; padding: 13px 66px 13px 14px; font-size: 15px; color: #111827;
            border: 1.5px solid #e5e7eb; border-radius: 12px; background: #f9fafb; transition: .2s;
        }
        .field input[type=email] { padding-right: 14px; }
        .field input:focus { outline: none; border-color: #5B8DEF; background: #fff; box-shadow: 0 0 0 4px rgba(91, 141, 239, .15); }
        .toggle {
            position: absolute; right: 8px; bottom: 7px; border: 0; background: none; cursor: pointer;
            font-size: 12px; font-weight: 600; color: #2F5BB7; padding: 6px 8px; border-radius: 8px;
        }
        .toggle:hover { background: #eaf1ff; }
        .ingat { display: flex; align-items: center; gap: 8px; font-size: 14px; color: #4b5563; margin-bottom: 22px; cursor: pointer; font-weight: 400; }
        .ingat input { width: 17px; height: 17px; accent-color: #2F5BB7; cursor: pointer; }
        .btn {
            width: 100%; padding: 14px; border: 0; border-radius: 12px; cursor: pointer;
            font-size: 15px; font-weight: 600; color: #fff;
            background: linear-gradient(135deg, #5B8DEF, #2F5BB7); transition: .2s;
            box-shadow: 0 8px 18px rgba(47, 91, 183, .3);
        }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 12px 24px rgba(47, 91, 183, .35); }
        .error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 11px 14px; border-radius: 12px; font-size: 13px; margin-bottom: 18px; }
        .foot { text-align: center; margin-top: 24px; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Tanya DIVA">
        </div>
        <h1>Selamat Datang, Admin</h1>
        <p class="sub">Masuk untuk mengelola aplikasi Tanya DIVA.</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.proses') }}" autocomplete="on">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" autocomplete="username"
                       value="{{ old('email', $emailTersimpan ?? '') }}" placeholder="admintanyadiva@gmail.com" required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="current-password"
                       placeholder="Masukkan password" required>
                <button type="button" class="toggle" onclick="lihat()" id="tombolLihat">Lihat</button>
            </div>

            <label class="ingat">
                <input type="checkbox" name="ingat" value="1" checked>
                Ingat saya
            </label>

            <button type="submit" class="btn">Masuk</button>
        </form>

        <p class="foot">Sekretariat DPRD Kab. Wonosobo</p>
    </div>

    <script>
        function lihat() {
            var p = document.getElementById('password');
            var t = document.getElementById('tombolLihat');
            if (p.type === 'password') { p.type = 'text'; t.textContent = 'Sembunyi'; }
            else { p.type = 'password'; t.textContent = 'Lihat'; }
        }
    </script>
</body>
</html>