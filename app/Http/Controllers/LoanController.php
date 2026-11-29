<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    // READ: Menampilkan alat dan riwayat peminjaman
    public function index()
    {
        $user = auth()->user();
        $companyId = $user->company_id;

        // Mengambil alat milik perusahaan yang sedang login
        $equipment = Equipment::where('company_id', $companyId)
            ->where('jumlah', '>', 0)
            ->where('kondisi', 'Baik')
            ->orderBy('nama_alat')
            ->get();

        // Mengambil riwayat peminjaman perusahaan
        $loansQuery = Loan::where('company_id', $companyId)
            ->with('equipment')
            ->latest();

        // Peminjam hanya melihat pengajuannya sendiri
        if ($user->role === 'peminjam') {
            $loansQuery->where('user_id', $user->id);
        }

        $loans = $loansQuery->get();

        return view('loans.index', compact('equipment', 'loans'));
    }


    // CREATE: Mengajukan peminjaman
    public function store(Request $request)
    {
        $user = auth()->user();
        $companyId = $user->company_id;

        $validated = $request->validate([
            'nama_peminjam' => 'required|string|max:255',

            'equipment_id' => [
                'required',
                Rule::exists('equipment', 'id')
                    ->where('company_id', $companyId),
            ],

            'jumlah_pinjam' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        DB::transaction(function () use ($validated, $user, $companyId) {

            $item = Equipment::where('company_id', $companyId)
                ->whereKey($validated['equipment_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($item->kondisi !== 'Baik') {
                throw ValidationException::withMessages([
                    'equipment_id' => 'Alat tidak tersedia untuk dipinjam.',
                ]);
            }

            if ($validated['jumlah_pinjam'] > $item->jumlah) {
                throw ValidationException::withMessages([
                    'jumlah_pinjam' => 'Jumlah pinjaman melebihi stok tersedia.',
                ]);
            }

            Loan::create([
                'company_id' => $companyId,
                'user_id' => $user->id,

                // Menggunakan nama yang diisi peminjam
                'nama_peminjam' => $validated['nama_peminjam'],

                'equipment_id' => $validated['equipment_id'],
                'jumlah_pinjam' => $validated['jumlah_pinjam'],
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali' => $validated['tanggal_kembali'],
                'status' => 'Menunggu',
            ]);
        });

        return redirect()
            ->route('loans.index')
            ->with('success', 'Pengajuan peminjaman berhasil disimpan!');
    }


    // Memastikan pengajuan milik peminjam yang sedang login
    private function checkPendingLoan(Loan $loan)
    {
        abort_unless(
            $loan->company_id == auth()->user()->company_id
            && $loan->user_id == auth()->id(),
            404
        );

        abort_unless(
            $loan->status === 'Menunggu',
            403,
            'Pengajuan yang sudah diproses tidak dapat diubah.'
        );
    }


    // EDIT: Menampilkan formulir edit peminjaman
    public function edit(Loan $loan)
    {
        $this->checkPendingLoan($loan);

        $equipment = Equipment::where(
            'company_id',
            auth()->user()->company_id
        )
            ->where(function ($query) use ($loan) {

                $query->where(function ($q) {
                    $q->where('jumlah', '>', 0)
                      ->where('kondisi', 'Baik');
                })

                ->orWhere('id', $loan->equipment_id);

            })
            ->orderBy('nama_alat')
            ->get();

        return view('loans.edit', compact('loan', 'equipment'));
    }


    // UPDATE: Menyimpan perubahan pengajuan
    public function update(Request $request, Loan $loan)
    {
        $this->checkPendingLoan($loan);

        $companyId = auth()->user()->company_id;

        $validated = $request->validate([

            // Nama peminjam dapat diubah sendiri
            'nama_peminjam' => 'required|string|max:255',

            'equipment_id' => [
                'required',
                Rule::exists('equipment', 'id')
                    ->where('company_id', $companyId),
            ],

            'jumlah_pinjam' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        DB::transaction(function () use ($loan, $validated, $companyId) {

            $currentLoan = Loan::where('company_id', $companyId)
                ->where('user_id', auth()->id())
                ->whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($currentLoan->status !== 'Menunggu') {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan sudah diproses dan tidak dapat diubah.',
                ]);
            }

            $item = Equipment::where('company_id', $companyId)
                ->whereKey($validated['equipment_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($item->kondisi !== 'Baik') {
                throw ValidationException::withMessages([
                    'equipment_id' => 'Alat tidak tersedia untuk dipinjam.',
                ]);
            }

            if ($validated['jumlah_pinjam'] > $item->jumlah) {
                throw ValidationException::withMessages([
                    'jumlah_pinjam' => 'Jumlah pinjaman melebihi stok tersedia.',
                ]);
            }

            $currentLoan->update($validated);
        });

        return redirect()
            ->route('loans.index')
            ->with('success', 'Pengajuan peminjaman berhasil diperbarui!');
    }


    // DELETE: Menghapus pengajuan peminjaman
    public function destroy(Loan $loan)
    {
        $this->checkPendingLoan($loan);

        DB::transaction(function () use ($loan) {

            $currentLoan = Loan::where(
                'company_id',
                auth()->user()->company_id
            )
                ->where('user_id', auth()->id())
                ->whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($currentLoan->status !== 'Menunggu') {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan yang sudah diproses tidak dapat dihapus.',
                ]);
            }

            $currentLoan->delete();
        });

        return redirect()
            ->route('loans.index')
            ->with('success', 'Pengajuan peminjaman berhasil dihapus!');
    }


    // UPDATE STATUS: Khusus Admin
    public function updateStatus(Request $request, Loan $loan)
    {
        $companyId = auth()->user()->company_id;

        // Memastikan Admin hanya mengelola data perusahaannya
        abort_unless($loan->company_id == $companyId, 404);

        $validated = $request->validate([
            'status' => 'required|in:Disetujui,Ditolak,Dikembalikan',
        ]);

        DB::transaction(function () use ($loan, $validated, $companyId) {

            $currentLoan = Loan::where('company_id', $companyId)
                ->whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            $item = Equipment::where('company_id', $companyId)
                ->whereKey($currentLoan->equipment_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Jika pengajuan masih menunggu
            if ($currentLoan->status === 'Menunggu') {

                if ($validated['status'] === 'Disetujui') {

                    if ($item->jumlah < $currentLoan->jumlah_pinjam) {
                        throw ValidationException::withMessages([
                            'status' => 'Stok tidak mencukupi untuk menyetujui pengajuan.',
                        ]);
                    }

                    // Mengurangi stok ketika disetujui
                    $item->decrement(
                        'jumlah',
                        $currentLoan->jumlah_pinjam
                    );

                } elseif ($validated['status'] !== 'Ditolak') {

                    throw ValidationException::withMessages([
                        'status' => 'Status tujuan tidak valid.',
                    ]);
                }

            }

            // Jika alat sudah disetujui dan dikembalikan
            elseif (
                $currentLoan->status === 'Disetujui'
                && $validated['status'] === 'Dikembalikan'
            ) {

                // Mengembalikan stok alat
                $item->increment(
                    'jumlah',
                    $currentLoan->jumlah_pinjam
                );

            } else {

                throw ValidationException::withMessages([
                    'status' => 'Pengajuan ini sudah diproses atau status tidak valid.',
                ]);
            }

            // Menyimpan perubahan status
            $currentLoan->update([
                'status' => $validated['status'],
            ]);
        });

        return redirect()
            ->route('loans.index')
            ->with('success', 'Status peminjaman berhasil diperbarui!');
    }
}
