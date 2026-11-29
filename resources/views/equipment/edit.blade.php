
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Alat | MediaGear</title>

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
            max-width: 700px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-top: 15px;
        }

        input, textarea, select {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font: inherit;
        }

        button, .back {
            display: inline-block;
            padding: 12px 18px;
            margin-top: 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        button {
            background: #2563eb;
            color: white;
        }

        .back {
            background: #64748b;
            color: white;
        }

        .error {
            color: #dc2626;
        }
    </style>
</head>

<body>

<header>
    <h2>MediaGear — Edit Katalog</h2>
</header>

<main>
    <section class="panel">

        <h2>Edit Data Alat</h2>

        <form action="{{ route('equipment.update', $item->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <label>Nama Alat</label>
            <input type="text"
                   name="nama_alat"
                   value="{{ old('nama_alat', $item->nama_alat) }}"
                   required>

            @error('nama_alat')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Kategori</label>
            <select name="category_id" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4">{{ old('deskripsi', $item->deskripsi) }}</textarea>

            @error('deskripsi')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Jumlah Stok</label>
            <input type="number"
                   name="jumlah"
                   min="0"
                   value="{{ old('jumlah', $item->jumlah) }}"
                   required>

            @error('jumlah')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Kondisi Alat</label>
            <select name="kondisi" required>
                <option value="Baik"
                    {{ old('kondisi', $item->kondisi) == 'Baik' ? 'selected' : '' }}>
                    Baik
                </option>

                <option value="Perlu Perbaikan"
                    {{ old('kondisi', $item->kondisi) == 'Perlu Perbaikan' ? 'selected' : '' }}>
                    Perlu Perbaikan
                </option>

                <option value="Rusak"
                    {{ old('kondisi', $item->kondisi) == 'Rusak' ? 'selected' : '' }}>
                    Rusak
                </option>
            </select>

            @error('kondisi')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit">Simpan Perubahan</button>

            <a href="{{ route('equipment.index') }}" class="back">
                Kembali
            </a>

        </form>

    </section>
</main>

</body>
</html>
