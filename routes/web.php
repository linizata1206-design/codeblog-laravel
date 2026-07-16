<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Models\Post;
use App\Models\Category;
use App\Http\Controllers\CommentController;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    $search = request('search');
    $category = request('category');

    $posts = Post::with(['category', 'user'])
        ->where('status', 'published')

        ->when($search, function ($query) use ($search) {

            $query->where(function ($q) use ($search) {

                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('content', 'LIKE', "%{$search}%")
                  ->orWhereHas('category', function ($c) use ($search) {
                      $c->where('name', 'LIKE', "%{$search}%");
                  });

            });

        })

        ->when($category, function ($query) use ($category) {
            $query->where('category_id', $category);
        })

        ->latest()
        ->get();

    $categories = Category::all();

    return view('welcome', compact('posts', 'categories'));

})->name('home');


/*
|--------------------------------------------------------------------------
| Kategori — PUBLIK (opsional, kalau nanti mau ada halaman kategori publik)
|--------------------------------------------------------------------------
*/

// Route::get('/categories', [CategoryController::class, 'publicIndex'])->name('categories.public');


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    $totalPosts = Post::where('user_id', auth()->id())->count();

    $publishedPosts = Post::where('user_id', auth()->id())
        ->where('status', 'published')
        ->count();

    $draftPosts = Post::where('user_id', auth()->id())
        ->where('status', 'draft')
        ->count();

    return view('dashboard', compact(
        'totalPosts',
        'publishedPosts',
        'draftPosts'
    ));

})->middleware(['auth', 'verified'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| Route yang WAJIB LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // 'show' didaftarkan manual di bagian PUBLIK (paling bawah file ini),
    // jadi di-exclude di sini supaya tidak dobel. Route seperti 'create',
    // 'store', 'edit', 'update', 'destroy' WAJIB login, jadi masuk grup ini.
    Route::resource('posts', PostController::class)->except(['show']);

    // CRUD Kategori — WAJIB login, hanya untuk kategori milik user sendiri.
    Route::resource('categories', CategoryController::class)->except(['show']);

});


/*
|--------------------------------------------------------------------------
| Artikel — Detail (PUBLIK, boleh diakses tanpa login)
|--------------------------------------------------------------------------
| PENTING: route dengan parameter dinamis seperti {post} HARUS didaftarkan
| PALING BAWAH (setelah semua route statis seperti /posts/create,
| /posts/{post}/edit, dll). Kalau ditaruh di atas, Laravel akan mencocokkan
| /posts/create ke route ini duluan dan menganggap "create" sebagai value
| {post}, sehingga muncul 404 saat controller mencari artikel dengan id
| "create" yang tidak ada.
|
| Halaman detail artikel WAJIB bisa dibuka pengunjung umum tanpa login,
| sesuai Modul 4 pada soal project.
*/

Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');


require __DIR__.'/auth.php';