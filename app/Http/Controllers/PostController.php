<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua data artikel milik user yang sedang login
        $posts = Post::with('category')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('user_id', auth()->id())->get();
        return view('posts.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'content'     => 'required|string',
            'status'      => 'required|in:draft,published',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Pastikan kategori yang dipilih memang milik user yang sedang login
        $category = Category::where('id', $validated['category_id'])
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $data = [
            'title'       => $validated['title'],
            'category_id' => $category->id,
            'content'     => $validated['content'],
            'status'      => $validated['status'],
            'user_id'     => auth()->id(),
            'slug'        => Str::slug($validated['title']) . '-' . Str::random(5),
        ];

        // Gambar dipindahkan ke folder public/uploads
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $data['image'] = $filename;
        }

        Post::create($data);

        return redirect()->route('posts.index')->with('success', 'Artikel berhasil ditambahkan!');
    }

    /**
     * Display the specified resource. (PUBLIK — bisa diakses tanpa login)
     */
    public function show(string $id)
    {
        $post = Post::with(['category', 'user'])->findOrFail($id);

        // Artikel berstatus draft hanya boleh dilihat oleh pemiliknya sendiri
        if ($post->status !== 'published') {
            abort_if(!auth()->check() || $post->user_id !== auth()->id(), 404);
        }

        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post = Post::findOrFail($id);

        // Hanya boleh edit artikel milik sendiri
        abort_if($post->user_id !== auth()->id(), 403);

        $categories = Category::where('user_id', auth()->id())->get();

        return view('posts.edit', compact('post', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $post = Post::findOrFail($id);

        // Hanya boleh update artikel milik sendiri
        abort_if($post->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'content'     => 'required|string',
            'status'      => 'required|in:draft,published',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Pastikan kategori yang dipilih memang milik user yang sedang login
        $category = Category::where('id', $validated['category_id'])
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $data = [
            'category_id' => $category->id,
            'title'       => $validated['title'],
            'slug'        => Str::slug($validated['title']) . '-' . Str::random(5),
            'content'     => $validated['content'],
            'status'      => $validated['status'],
        ];

        // Jika user upload gambar baru saat mengedit
        if ($request->hasFile('image')) {
            // Hapus gambar lama supaya tidak menumpuk sampah
            if ($post->image && file_exists(public_path('uploads/' . $post->image))) {
                @unlink(public_path('uploads/' . $post->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $data['image'] = $filename;
        }

        $post->update($data);

        return redirect()->route('posts.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);

        // Hanya boleh hapus artikel milik sendiri
        abort_if($post->user_id !== auth()->id(), 403);

        // Hapus juga file gambar terkait supaya tidak jadi sampah
        if ($post->image && file_exists(public_path('uploads/' . $post->image))) {
            @unlink(public_path('uploads/' . $post->image));
        }

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Artikel berhasil dihapus!');
    }
}