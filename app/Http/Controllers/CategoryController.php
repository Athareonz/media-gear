<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Memastikan kategori milik perusahaan yang sedang login
    private function checkCompany(Category $category)
    {
        abort_unless(
            $category->company_id == auth()->user()->company_id,
            404
        );
    }

    // READ
    public function index()
    {
        $categories = Category::where(
            'company_id',
            auth()->user()->company_id
        )->latest()->get();

        return view('categories.index', compact('categories'));
    }

    // CREATE / STORE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        Category::create([
            ...$validated,
            'company_id' => auth()->user()->company_id,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    // EDIT
    public function edit(Category $category)
    {
        $this->checkCompany($category);

        return view('categories.edit', compact('category'));
    }

    // UPDATE
    public function update(Request $request, Category $category)
    {
        $this->checkCompany($category);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $category->update($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    // DELETE
    public function destroy(Category $category)
    {
        $this->checkCompany($category);

        // Cegah penghapusan kategori yang masih digunakan alat
        if ($category->equipment()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh katalog alat.');
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}