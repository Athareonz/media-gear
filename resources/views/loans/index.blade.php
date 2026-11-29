
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Alat | MediaGear</title>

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

        header h2 { margin-top: 0; }
        a { text-decoration: none; }

        .nav {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 16px;
        }

        .nav a {
            display: inline-block;
            padding: 10px 14px;
            border-radius: 6px;
            color: white;
            font-weight: bold;
            background: #2563eb;
        }

        .nav a.green { background: #16a34a; }

        main {
            max-width: 1100px;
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

        input, select, button {
            display: block;
            width: 100%;
            padding: 12px;
            margin: 8px 0 16px;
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

        button:hover { opacity: .9; }

        .success { color: #15803d; }
        .error { color: #dc2626; }
        .muted { color: #64748b; }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            vertical-align: middle;
        }

        th { background: #eff6ff; }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 5px;
            background: #fef3c7;
            color: #92400e;
        }

        .action-form { margin: 0 0 6px; }

        .action-form button {
            width: auto;
            margin: 4px 0;
            padding: 8px 12px;
        }

        .btn-edit {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            margin-bottom: 6px;
        }

        .btn-delete {
            background: #dc2626;
            width: auto;
            padding: 8px 12px;
        }

        @media (max-width: 600px) {
            header { padding: 22px; }
            main { padding: 0 14px; }
        }
    </style>
</head>

<body>
<header>
    <h2>MediaGear</h2>
    <p>Sistem Informasi Peminjaman Alat Media</p>

    <nav class="nav">
        <a href="/">Beranda</a>
        <a href="{{ route('equipment.index') }}">Katalog Alat</a>

        @if (auth()->user()->role === 'admin')
            <a href="{{ route('categories.index') }}" class="green">
                Kelola Kategori
            </a>
        @endif
    </nav>
</header>

<main>
    <h1>Peminjaman Alat</h1>
    <p>Ajukan peminjaman peralatan fotografi, videografi, dan desain grafis.</p>

    @if (session('success'))
        <section class="panel success">
            <strong>{{ session('success') }}</strong>
        </section>
    @endif

    @if (session('error'))
        <section class="panel error">
            <strong>{{ session('error') }}</strong>
        </section>
    @endif

    @if ($errors->any())
        <section class="panel error">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="panel">
        <h2>Formulir Pengajuan</h2>

        @if ($equipment->isEmpty())
            <p class="muted">
                Belum ada alat dengan stok tersedia dan kondisi baik.
            </p>
        @else
            <form action="{{ route('loans.store') }}" method="POST">
                @csrf
  
                <label for="nama_peminjam">Nama peminjam</label>
                <input
                 id="nama_peminjam"
                 type="text"
                 name="nama_peminjam"
                 value="{{ old('nama_peminjam') }}"
                 placeholder="Masukkan nama lengkap peminjam"
                 required
>


                <label for="equipment_id">Pilih alat</label>
                <select id="equipment_id" name="equipment_id" required>
                    <option value="">-- Pilih alat --</option>
                    @foreach ($equipment as $item)
                        <option
                            value="{{ $item->id }}"
                            {{ old('equipment_id') == $item->id ? 'selected' : '' }}
                        >
                            {{ $item->nama_alat }} — Stok: {{ $item->jumlah }}
                        </option>
                    @endforeach
                </select>

                <label for="jumlah_pinjam">Jumlah yang dipinjam</label>
                <input
                    id="jumlah_pinjam"
                    type="number"
                    name="jumlah_pinjam"
                    min="1"
                    value="{{ old('jumlah_pinjam', 1) }}"
                    required
                >

                <label for="tanggal_pinjam">Tanggal pinjam</label>
                <input
                    id="tanggal_pinjam"
                    type="date"
                    name="tanggal_pinjam"
                    value="{{ old('tanggal_pinjam') }}"
                    required
                >

                <label for="tanggal_kembali">Tanggal kembali</label>
                <input
                    id="tanggal_kembali"
                    type="date"
                    name="tanggal_kembali"
                    value="{{ old('tanggal_kembali') }}"
                    required
                >

                <button type="submit">Ajukan Peminjaman</button>
            </form>
        @endif
    </section>

    <section class="panel">
        <h2>Riwayat Pengajuan Peminjaman</h2>

        @if ($loans->isEmpty())
            <p class="muted">Belum ada pengajuan peminjaman.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Peminjam</th>
                            <th>Nama Alat</th>
                            <th>Jumlah</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($loans as $loan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $loan->nama_peminjam }}</td>
                                <td>{{ $loan->equipment->nama_alat ?? 'Alat tidak tersedia' }}</td>
                                <td>{{ $loan->jumlah_pinjam }}</td>
                                <td>{{ $loan->tanggal_pinjam }}</td>
                                <td>{{ $loan->tanggal_kembali }}</td>
                                <td>
                                    <span class="status">{{ $loan->status }}</span>
                                </td>

                                <td>
                                    @if (auth()->user()->role === 'admin')

                                        @if ($loan->status === 'Menunggu')
                                            <form class="action-form"
                                                  action="{{ route('loans.updateStatus', $loan) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="Disetujui">
                                                <button type="submit">Setujui</button>
                                            </form>

                                            <form class="action-form"
                                                  action="{{ route('loans.updateStatus', $loan) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="Ditolak">
                                                <button type="submit" class="btn-delete">
                                                    Tolak
                                                </button>
                                            </form>

                                        @elseif ($loan->status === 'Disetujui')
                                            <form class="action-form"
                                                  action="{{ route('loans.updateStatus', $loan) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="Dikembalikan">
                                                <button type="submit" style="background:#16a34a">
                                                    Kembalikan
                                                </button>
                                            </form>
                                        @else
                                            <span class="muted">Selesai</span>
                                        @endif

                                    @elseif (
                                        auth()->user()->role === 'peminjam'
                                        && $loan->status === 'Menunggu'
                                    )
                                        <a class="btn-edit"
                                           href="{{ route('loans.edit', $loan) }}">
                                            Edit
                                        </a>

                                        <form class="action-form"
                                              action="{{ route('loans.destroy', $loan) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus pengajuan peminjaman ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="muted">Tidak ada aksi</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</main>
</body>
</html>
