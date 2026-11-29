<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipmentController extends Controller
{
    // Memastikan pengguna memiliki company
    private function companyId()
    {
        $companyId = auth()->user()->company_id;

        abort_unless($companyId, 403, 'Akun tidak memiliki company.');

        return $companyId;
    }

    // Memastikan pengguna adalah admin
    private function ensureAdmin()
    {
        abort_unless(
            auth()->user()->role === 'admin',
            403,
            'Hanya admin yang diizinkan mengelola katalog.'
        );
    }

    // INDEX: Menampilkan semua katalog
    public function index()
    {
        $companyId = $this->companyId();

        $equipment = Equipment::where('company_id', $companyId)
            ->with('category')
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Data katalog berhasil diambil.',
            'data' => $equipment
        ], 200);
    }

    // STORE: Menambahkan alat (Khusus Admin)
    public function store(Request $request)
    {
        $this->ensureAdmin();
        $companyId = $this->companyId();

        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')
                    ->where('company_id', $companyId),
            ],
            'nama_alat' => 'required|string|min:3|max:255',
            'deskripsi' => 'nullable|string|max:255',
            'jumlah' => 'required|integer|min:0',
            'kondisi' => 'required|string|max:100',
        ]);

        $equipment = Equipment::create([
            ...$validated,
            'company_id' => $companyId,
        ]);

        return response()->json([
            'message' => 'Alat berhasil ditambahkan.',
            'data' => $equipment->load('category')
        ], 201);
    }

    // SHOW: Menampilkan detail alat
    public function show($id)
    {
        $companyId = $this->companyId();

        $equipment = Equipment::where('company_id', $companyId)
            ->with('category')
            ->findOrFail($id);

        return response()->json([
            'message' => 'Detail alat berhasil diambil.',
            'data' => $equipment
        ], 200);
    }

    // UPDATE: Memperbarui alat (Khusus Admin)
    public function update(Request $request, $id)
    {
        $this->ensureAdmin();
        $companyId = $this->companyId();

        $equipment = Equipment::where('company_id', $companyId)
            ->findOrFail($id);

        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')
                    ->where('company_id', $companyId),
            ],
            'nama_alat' => 'required|string|min:3|max:255',
            'deskripsi' => 'nullable|string|max:255',
            'jumlah' => 'required|integer|min:0',
            'kondisi' => 'required|string|max:100',
        ]);

        $equipment->update($validated);

        return response()->json([
            'message' => 'Alat berhasil diperbarui.',
            'data' => $equipment->fresh()->load('category')
        ], 200);
    }

    // DELETE: Menghapus alat (Khusus Admin)
    public function destroy($id)
    {
        $this->ensureAdmin();
        $companyId = $this->companyId();

        $equipment = Equipment::where('company_id', $companyId)
            ->findOrFail($id);

        $hasLoan = Loan::where('company_id', $companyId)
            ->where('equipment_id', $equipment->id)
            ->exists();

        if ($hasLoan) {
            return response()->json([
                'message' => 'Alat tidak dapat dihapus karena memiliki riwayat peminjaman.'
            ], 422);
        }

        $equipment->delete();

        return response()->json([
            'message' => 'Alat berhasil dihapus.'
        ], 200);
    }
}