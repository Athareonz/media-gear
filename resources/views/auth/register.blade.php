
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Perusahaan - MediaGear</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 430px;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
        }

        h2 {
            text-align: center;
            color: #1e293b;
        }

        p {
            text-align: center;
            color: #64748b;
        }

        label {
            display: block;
            margin-top: 16px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 22px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .link {
            margin-top: 18px;
            text-align: center;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Daftar Perusahaan</h2>
    <p>Buat perusahaan dan akun Admin MediaGear</p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <label>Nama Perusahaan</label>
        <input
            type="text"
            name="nama_company"
            value="{{ old('nama_company') }}"
            placeholder="Masukkan nama perusahaan"
            required
        >

        <label>Username Admin</label>
        <input
            type="text"
            name="username"
            value="{{ old('username') }}"
            placeholder="Buat username Admin"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            placeholder="Minimal 8 karakter"
            required
        >

        <label>Konfirmasi Password</label>
        <input
            type="password"
            name="password_confirmation"
            placeholder="Ulangi password"
            required
        >

        <button type="submit">Daftar Perusahaan</button>
    </form>

    <div class="link">
        Sudah punya akun?
        <a href="{{ route('login') }}">Login</a>
    </div>
</div>

</body>
</html>
