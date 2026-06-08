<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ArticleComment;

class ArticleCommentController extends Controller
{
    // TUGAS 3: Fitur hapus komentar di halaman single
    function delete(string $id, Request $request)
    {
        $comment = ArticleComment::where('id', $id)->first();
        if (!$comment)
            return abort(404);

        // Simpan slug artikel sebelum komentar dihapus
        $slug = $comment->article->slug;

        if ($comment->delete()) {
            return redirect()->route('article.single', ['slug' => $slug])
                ->withSuccess('Komentar berhasil dihapus');
        }
    }

    // TUGAS 4: Fitur ubah komentar di halaman single
    function edit(string $id, Request $request)
    {
        $comment = ArticleComment::where('id', $id)->first();
        if (!$comment)
            return abort(404);

        // Update isi komentar, updated_at otomatis diperbarui oleh Laravel
        $comment->content = $request->comment;
        $comment->save();

        return redirect()->route('article.single', ['slug' => $comment->article->slug])
            ->withSuccess('Komentar berhasil diubah');
    }
}
