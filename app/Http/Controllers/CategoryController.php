<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Tampilkan daftar kategori milik user yang sedang login.
     */
    public function index()
    {
        $categories = Category::where('user_id', auth()->id())
            ->withCount('posts') // sesuai nama relasi di Model Category: posts()
            ->latest()
            ->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Tampilkan form tambah kategori baru.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Simpan kategori baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        Category::create([
            'user_id'     => auth()->id(),
            'name'        => $validated['name'],
            'slug'        => Str::slug($validated['name']) . '-' . uniqid(),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit kategori.
     */
    public function edit(Category $category)
    {
        // Hanya boleh edit kategori milik sendiri
        abort_if($category->user_id !== auth()->id(), 403);

        return view('categories.edit', compact('category'));
    }

    /**
     * Update kategori yang sudah ada.
     */
    public function update(Request $request, Category $category)
    {
        abort_if($category->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $category->update([
            'name'        => $validated['name'],
            'slug'        => Str::slug($validated['name']) . '-' . $category->id,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Hapus kategori.
     */
    public function destroy(Category $category)
    {
        abort_if($category->user_id !== auth()->id(), 403);

        // Cegah hapus kategori yang masih dipakai artikel
        if ($category->posts()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih dipakai oleh artikel.');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}