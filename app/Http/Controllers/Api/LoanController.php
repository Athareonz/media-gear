<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    // CREATE: Mengajukan peminjaman melalui API
    public function store(Request $request)
    {
        $user = $request->user();
        $companyId = $user->company_id;

        if (!$companyId) {
            return response()->json([
                'message' => 'Akun tidak memiliki company.'
            ], 403);
        }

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

        $loan = DB::transaction(function () use (
            $validated,
            $user,
            $companyId
        ) {
            $equipment = Equipment::where('company_id', $companyId)
                ->whereKey($validated['equipment_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($equipment->kondisi !== 'Baik') {
                throw ValidationException::withMessages([
                    'equipment_id' => 'Alat tidak dalam kondisi baik.',
                ]);
            }

            if ($validated['jumlah_pinjam'] > $equipment->jumlah) {
                throw ValidationException::withMessages([
                    'jumlah_pinjam' => 'Jumlah alat yang tersedia tidak mencukupi.',
                ]);
            }

            return Loan::create([
                'company_id' => $companyId,
                'user_id' => $user->id,
                'nama_peminjam' => $validated['nama_peminjam'],
                'equipment_id' => $validated['equipment_id'],
                'jumlah_pinjam' => $validated['jumlah_pinjam'],
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali' => $validated['tanggal_kembali'],
                'status' => 'Menunggu',
            ]);
        });

        return response()->json([
            'message' => 'Pengajuan peminjaman berhasil disimpan.',
            'data' => $loan->load('equipment'),
        ], 201);
    }
}
