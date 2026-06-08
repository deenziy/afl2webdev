<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Support\Str;
use App\Models\ArticleComment;
use App\Models\ArticleCategory;

class ArticleController extends Controller
{
    // TUGAS 2 & 5: Tambahkan fitur pencarian dan pengurutan A-Z / Z-A
    function list(Request $request)
    {
        // TUGAS 2: Ambil query parameter 'search' dari URL
        $search = $request->query('search');

        // TUGAS 5: Ambil query parameter 'sort' untuk pengurutan, default 'asc' (A-Z)
        $sort = $request->query('sort', 'asc');

        $articles = Article::query()
            // TUGAS 2: Filter artikel berdasarkan judul atau isi konten
            ->when($search, function ($query) use ($search) {
                $query->where('title', 'like', "%$search%")
                    ->orWhere('content', 'like', "%$search%");
            })
            // TUGAS 5: Urutkan berdasarkan judul A-Z atau Z-A
            ->orderBy('title', $sort)
            ->get();

        return view('article.list', [
            'articles' => $articles,
            'search' => $search,
            'sort' => $sort
        ]);
    }

    function create(Request $request)
    {
        if ($request->isMethod('post')) {
            $article = Article::create([
                'slug' => Str::slug($request->title),
                'title' => $request->title,
                'content' => $request->input('content'),
                'article_category_id' => $request->input('article_category_id')
            ]);

            Article::factory()->count(5)->create();

            if ($article) {
                return redirect()->route('article.list')
                    ->withSuccess('Artikel berhasil dibuat');
            }

            return back()->withInput()
                ->withErrors([
                    'alert' => 'Gagal menyimpan artikel'
                ]);
        }

        return view('article.form', [
            'categories' => ArticleCategory::orderBy('name')->get()
        ]);
    }

    function single(string $slug, Request $request)
    {
        $article = Article::where('slug', $slug)->first();
        if (!$article)
            return abort(404);

        return view('article.single', [
            'article' => $article
        ]);
    }

    function edit(string $id, Request $request)
    {
        $article = Article::where('id', $id)->first();
        if (!$article)
            return abort(404);

        if ($request->isMethod('post')) {
            $article->slug = Str::slug($request->title);
            $article->title = $request->title;
            $article->content = $request->input('content');
            $article->article_category_id = $request->article_category_id;
            $updated = $article->save();

            if ($updated) {
                return redirect()->route('article.single', [
                    'slug' => $article->slug
                ])->withSuccess('Artikel berhasil diubah');
            }

            return back()->withInput()
                ->withErrors([
                    'alert' => 'Gagal menyimpan artikel'
                ]);
        }

        return view('article.form', [
            'article' => $article,
            'categories' => ArticleCategory::orderBy('name')->get()
        ]);
    }

    function delete(string $id, Request $request)
    {
        $article = Article::where('id', $id)->first();
        if (!$article)
            return abort(404);

        if ($article->delete()) {
            return redirect()->route('article.list')
                ->withSuccess('Artikel telah dihapus');
        }
    }

    function comment(string $id, Request $request)
    {
        $article = Article::where('id', $id)->first();
        if (!$article)
            return abort(404);

        $comment = ArticleComment::create([
            'article_id' => $article->id,
            'content' => $request->comment
        ]);

        if ($comment) {
            return redirect()->route('article.single', ['slug' => $article->slug])
                ->withSuccess('Komentar berhasil ditambahkan');
        }

        return back()->withInput()
            ->withErrors([
                'message' => 'Gagal menambahkan komentar'
            ]);
    }
}
