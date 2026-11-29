
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori | MediaGear</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #172554;
            margin: 0;
        }

        header {
            background: #172554;
            color: white;
            padding: 24px 8%;
        }

        main {
            max-width: 850px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .panel {
            background: white;
            padding: 24px;
            margin-bottom: 20px;
            border-radius: 12px;
        }

        input, textarea, button {
            display: block;
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            margin: 10px 0;
        }

        input, textarea {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        button {
            background: #2563eb;
            color: white;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
        }

        .delete {
            background: #dc2626;
        }

        .success {
            color: #166534;
        }

        .error {
            color: #dc2626;
        }

        a {
            color: white;
        }

        .actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .actions form {
            margin: 0;
        }

        .actions button {
            width: auto;
            margin: 0;
        }

        .edit {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<header>
    <h2>MediaGear — Kelola Kategori</h2>
    <a href="/">Kembali ke Beranda</a>
</header>

<main>
    <h1>Pengelolaan Kategori</h1>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    @if ($errors->any())
        <div class="panel">
            @foreach ($errors->all() as $error)
                <p class="error">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <section class="panel">
        <h2>Tambah Kategori</h2>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <label>Nama kategori</label>
            <input type="text" name="nama_kategori"
                   value="{{ old('nama_kategori') }}" required>

            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="3">{{ old('deskripsi') }}</textarea>

            <button type="submit">Simpan Kategori</button>
        </form>
    </section>

    <section class="panel">
        <h2>Daftar Kategori</h2>

        @forelse ($categories as $category)
            <div class="panel">
                <h3>{{ $category->nama_kategori }}</h3>

                <p>{{ $category->deskripsi ?? 'Tidak ada deskripsi.' }}</p>

                <div class="actions">

                    <a href="{{ route('categories.edit', $category->id) }}"
                       class="edit">
                        Edit Kategori
                    </a>

                   <form action="{{ route('categories.destroy', $category) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="delete">
                            Hapus Kategori
                        </button>
                    </form>

                </div>
            </div>
        @empty
            <p>Belum ada kategori. Tambahkan kategori pertama.</p>
        @endforelse
    </section>
</main>

</body>
</html>
