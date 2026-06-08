<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArticleComment extends Model
{
    use HasFactory;

    protected $fillable = ['article_id', 'content'];

    // Relasi ke Article, dibutuhkan untuk TUGAS 3 & 4
    // agar bisa redirect kembali ke halaman single artikel
    function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}
