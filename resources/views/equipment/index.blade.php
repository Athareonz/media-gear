<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Alat | MediaGear</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #172554;
        }

        header {
            background: #172554;
            color: white;
            padding: 24px 8%;
        }

        header h2 { margin-top: 0; margin-bottom: 6px; }
        header p { margin: 0; color: #dbeafe; }

        a { text-decoration: none; }

        .header-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 16px;
        }

        .header-buttons a {
            padding: 10px 14px;
            border-radius: 6px;
            color: white;
            font-weight: bold;
            font-size: 14px;
        }

        .back-link { background: #2563eb; }
        .manage-link { background: #16a34a; }

        main {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .panel {
            background: white;
            padding: 24px;
            margin-bottom: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 8px #0000000a;
        }

        input, textarea, select, button {
            width: 100%;
            padding: 12px;
            margin: 8px 0 16px;
            font: inherit;
        }

        input, textarea, select {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        button {
            background: #2563eb;
            color: white;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover { background: #1d4ed8; }

        .success { color: #15803d; border-left: 4px solid #16a34a; }
        .error { color: #dc2626; border-left: 4px solid #dc2626; }

        .equipment-card {
            border: 1px solid #e2e8f0;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 16px;
        }

        .equipment-card h3 { margin-top: 0; }
        .muted { color: #64748b; }

        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 16px;
            align-items: center;
        }

        .action-buttons form {
            margin: 0;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: auto;
            margin: 0;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            color: white;
            border: 0;
            cursor: pointer;
            line-height: 1.2;
        }

        .btn-edit { background: #2563eb; }
        .btn-edit:hover { background: #1d4ed8; }

        .btn-delete { background: #dc2626; }
        .btn-delete:hover { background: #b91c1c; }

        @media (max-width: 600px) {
            header { padding: 20px 16px; }
            main { padding: 0 14px; }
            .panel { padding: 18px; }
        }
    </style>
</head>
<body>

<header>
    <h2>MediaGear</h2>
    <p>Katalog Peminjaman Alat Media</p>

    <div class="header-buttons">
        <a class="back-link" href="{{ url('/dashboard') }}">Kembali ke Dashboard</a>

        @if (auth()->user()->role === 'admin')
            <a class="manage-link" href="{{ route('categories.index') }}">Kelola Kategori</a>
        @endif

        <a class="manage-link" href="{{ route('loans.index') }}">Peminjaman Alat</a>
    </div>
</header>

<main>
    <h1>Katalog Alat</h1>
    <p>Daftar peralatan fotografi, videografi, dan desain grafis.</p>

    @if (session('success'))
        <div class="panel success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="panel error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="panel error">
            <strong>Data belum berhasil disimpan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (auth()->user()->role === 'admin')
        <section class="panel">
            <h2>Tambah Alat</h2>

            @if ($categories->isEmpty())
                <p class="muted">
                    Belum ada kategori. Buat kategori terlebih dahulu melalui
                    tombol Kelola Kategori.
                </p>
            @else
                <form action="{{ route('equipment.store') }}" method="POST">
                    @csrf

                    <label for="nama_alat">Nama alat</label>
                    <input
                        id="nama_alat"
                        type="text"
                        name="nama_alat"
                        value="{{ old('nama_alat') }}"
                        placeholder="Contoh: Kamera Canon EOS"
                        required
                    >

                    <label for="category_id">Kategori</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">-- Pilih kategori --</option>
                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->nama_kategori }}
                            </option>
                        @endforeach
                    </select>

                    <label for="deskripsi">Deskripsi</label>
                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        rows="3"
                        placeholder="Deskripsi alat"
                    >{{ old('deskripsi') }}</textarea>

                    <label for="jumlah">Jumlah stok</label>
                    <input
                        id="jumlah"
                        type="number"
                        name="jumlah"
                        min="0"
                        value="{{ old('jumlah', 1) }}"
                        required
                    >

                    <label for="kondisi">Kondisi alat</label>
                    <select id="kondisi" name="kondisi" required>
                        <option value="Baik" {{ old('kondisi', 'Baik') == 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Perlu Perbaikan" {{ old('kondisi') == 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                        <option value="Rusak" {{ old('kondisi') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                    </select>

                    <button type="submit">Simpan Alat</button>
                </form>
            @endif
        </section>
    @endif

    <section class="panel">
        <h2>Daftar Inventaris</h2>

        @forelse ($equipment as $item)
            <article class="equipment-card">
                <h3>{{ $item->nama_alat }}</h3>
                <p>
                    <strong>Kategori:</strong>
                    {{ $item->category->nama_kategori ?? 'Tanpa kategori' }}
                </p>
                <p>
                    <strong>Stok:</strong> {{ $item->jumlah }}
                </p>
                <p>
                    <strong>Kondisi:</strong> {{ $item->kondisi }}
                </p>
                <p>{{ $item->deskripsi ?? 'Tidak ada deskripsi.' }}</p>

                @if (auth()->user()->role === 'admin')
                    <div class="action-buttons">
                        <a href="{{ route('equipment.edit', $item->id) }}" class="btn-action btn-edit">
                            Edit Alat
                        </a>

                        <form action="{{ route('equipment.destroy', $item->id) }}"
                              method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus alat ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-action btn-delete">
                                Hapus Alat
                            </button>
                        </form>
                    </div>
                @endif
            </article>
        @empty
            <p class="muted">
                @if (auth()->user()->role === 'admin')
                    Belum ada data alat. Tambahkan alat melalui formulir di atas.
                @else
                    Belum ada data alat yang tersedia saat ini.
                @endif
            </p>
        @endforelse
    </section>
</main>

</body>
</html>