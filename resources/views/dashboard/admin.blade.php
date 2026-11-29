
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - MediaGear</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #172033;
        }

        header {
            background: #172554;
            color: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h2 {
            color: #93c5fd;
        }

        .container {
            padding: 45px 8%;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            margin-bottom: 10px;
        }

        .welcome p {
            color: #64748b;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .card h3 {
            margin-bottom: 12px;
        }

        .card p {
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }

        .logout button {
            padding: 10px 16px;
            border: none;
            border-radius: 7px;
            background: #dc2626;
            color: white;
            cursor: pointer;
        }

        @media(max-width: 700px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>MediaGear | Admin</h2>

    <form action="{{ route('logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Logout</button>
    </form>
</header>

<main class="container">

    <section class="welcome">
        <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>

        <p>
            Dashboard Administrator
            {{ auth()->user()->company->nama_company ?? 'MediaGear' }}
        </p>
    </section>

    <section class="grid">

        <article class="card">
            <h3>📷 Katalog Alat</h3>
            <p>Kelola data peralatan fotografi, videografi, dan desain grafis.</p>
            <a href="{{ route('equipment.index') }}" class="btn">Kelola Katalog</a>
        </article>

        <article class="card">
            <h3>📂 Kategori</h3>
            <p>Tambah, ubah, dan hapus kategori peralatan.</p>
            <a href="{{ route('categories.index') }}" class="btn">Kelola Kategori</a>
        </article>

        <article class="card">
            <h3>📋 Peminjaman</h3>
            <p>Periksa pengajuan dan kelola persetujuan peminjaman.</p>
            <a href="{{ route('loans.index') }}" class="btn">Kelola Peminjaman</a>
        </article>

        <article class="card">
            <h3>👥 Manajemen Peminjam</h3>
            <p>Kelola akun pengguna yang dapat meminjam peralatan perusahaan.</p>
            <a href="{{ route('users.index') }}" class="btn">Kelola Peminjam</a>
        </article>

    </section>

</main>

</body>
</html>
