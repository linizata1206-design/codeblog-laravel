<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Simpan komentar baru untuk sebuah artikel.
     * TIDAK memakai middleware auth — sesuai soal, komentar boleh
     * ditambahkan pengunjung tanpa login.
     */
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'content' => 'required|string|max:1000',
        ]);

        $post->comments()->create($validated);

        return redirect()
            ->route('posts.show', $post->id)
            ->with('success', 'Komentar berhasil ditambahkan!')
            ->withFragment('komentar'); // biar browser auto-scroll ke bagian komentar
    }
}