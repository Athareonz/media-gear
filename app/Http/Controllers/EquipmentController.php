<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipmentController extends Controller
{
    // Memastikan alat milik perusahaan yang sedang login
    private function checkCompany(Equipment $katalog)
    {
        abort_unless(
            $katalog->company_id == auth()->user()->company_id,
            404
        );
    }

    // INDEX
    public function index()
    {
        $companyId = auth()->user()->company_id;

        $equipment = Equipment::where('company_id', $companyId)
            ->with('category')
            ->latest()
            ->get();

        $categories = Category::where('company_id', $companyId)
            ->latest()
            ->get();

        return view('equipment.index', compact('equipment', 'categories'));
    }

    // CREATE
    public function create()
    {
        $categories = Category::where(
            'company_id',
            auth()->user()->company_id
        )->latest()->get();

        return view('equipment.create', compact('categories'));
    }

    // STORE
    public function store(Request $request)
    {
        $companyId = auth()->user()->company_id;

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

        Equipment::create([
            ...$validated,
            'company_id' => $companyId,
        ]);

        return redirect()
            ->route('equipment.index')
            ->with('success', 'Alat berhasil ditambahkan!');
    }

    // SHOW
    public function show(Equipment $katalog)
    {
        $this->checkCompany($katalog);

        $katalog->load('category');

        return view('equipment.show', [
            'item' => $katalog
        ]);
    }

    // EDIT
    public function edit(Equipment $katalog)
    {
        $this->checkCompany($katalog);

        $categories = Category::where(
            'company_id',
            auth()->user()->company_id
        )->latest()->get();

        return view('equipment.edit', [
            'item' => $katalog,
            'categories' => $categories
        ]);
    }

    // UPDATE
    public function update(Request $request, Equipment $katalog)
    {
        $this->checkCompany($katalog);

        $companyId = auth()->user()->company_id;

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

        $katalog->update($validated);

        return redirect()
            ->route('equipment.index')
            ->with('success', 'Alat berhasil diperbarui!');
    }

    // DELETE
    public function destroy(Equipment $katalog)
    {
        $this->checkCompany($katalog);

        $hasLoan = Loan::where('company_id', auth()->user()->company_id)
            ->where('equipment_id', $katalog->id)
            ->exists();

        if ($hasLoan) {
            return redirect()
                ->route('equipment.index')
                ->with('error', 'Alat tidak bisa dihapus karena memiliki riwayat peminjaman.');
        }

        $katalog->delete();

        return redirect()
            ->route('equipment.index')
            ->with('success', 'Alat berhasil dihapus!');
    }
}