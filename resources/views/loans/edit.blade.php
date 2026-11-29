
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peminjaman | MediaGear</title>

    <style>
        * {
            box-sizing: border-box;
        }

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

        header h2 {
            margin-top: 0;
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
            box-shadow: 0 2px 8px #0000000a;
        }

        label {
            display: block;
            font-weight: bold;
            margin-top: 14px;
        }

        input, select, button {
            display: block;
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            margin-bottom: 16px;
            font: inherit;
        }

        input, select {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        button {
            background: #2563eb;
            color: white;
            border: 0;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            opacity: .9;
        }

        .back {
            display: inline-block;
            margin-bottom: 18px;
            color: #2563eb;
            font-weight: bold;
            text-decoration: none;
        }

        .error {
            color: #dc2626;
            background: #fef2f2;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 18px;
        }

        .cancel {
            display: block;
            text-align: center;
            padding: 12px;
            background: #64748b;
            color: white;
            border-radius: 6px;
            text-decoration: none;
        }

        @media (max-width: 600px) {
            header {
                padding: 22px;
            }

            main {
                padding: 0 14px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>MediaGear</h2>
    <p>Edit Pengajuan Peminjaman Alat</p>
</header>

<main>

    <a href="{{ route('loans.index') }}" class="back">
        &larr; Kembali ke Peminjaman
    </a>

    <section class="panel">

        <h2>Formulir Edit Peminjaman</h2>

        <p>
            Silakan ubah data pengajuan peminjaman sebelum disetujui Admin.
        </p>

        @if ($errors->any())
            <div class="error">
                <strong>Periksa kembali data berikut:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('loans.update', $loan) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <label for="nama_peminjam">
                Nama Peminjam
            </label>

            <input
                type="text"
                id="nama_peminjam"
                name="nama_peminjam"
                value="{{ old('nama_peminjam', $loan->nama_peminjam) }}"
                placeholder="Masukkan nama lengkap peminjam"
                required
            >

            <label for="equipment_id">
                Pilih Alat
            </label>

            <select
                name="equipment_id"
                id="equipment_id"
                required
            >
                <option value="">-- Pilih Alat --</option>

                @foreach ($equipment as $item)
                    <option
                        value="{{ $item->id }}"
                        {{ old('equipment_id', $loan->equipment_id) == $item->id ? 'selected' : '' }}
                    >
                        {{ $item->nama_alat }} — Stok: {{ $item->jumlah }}
                    </option>
                @endforeach
            </select>

            <label for="jumlah_pinjam">
                Jumlah Pinjaman
            </label>

            <input
                type="number"
                id="jumlah_pinjam"
                name="jumlah_pinjam"
                min="1"
                value="{{ old('jumlah_pinjam', $loan->jumlah_pinjam) }}"
                required
            >

            <label for="tanggal_pinjam">
                Tanggal Pinjam
            </label>

            <input
                type="date"
                id="tanggal_pinjam"
                name="tanggal_pinjam"
                value="{{ old('tanggal_pinjam', $loan->tanggal_pinjam) }}"
                required
            >

            <label for="tanggal_kembali">
                Tanggal Kembali
            </label>

            <input
                type="date"
                id="tanggal_kembali"
                name="tanggal_kembali"
                value="{{ old('tanggal_kembali', $loan->tanggal_kembali) }}"
                required
            >

            <button type="submit">
                Simpan Perubahan
            </button>

            <a
                href="{{ route('loans.index') }}"
                class="cancel"
            >
                Batal
            </a>

        </form>

    </section>

</main>

</body>
</html>
