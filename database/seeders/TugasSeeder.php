<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\ArticleComment;
use Illuminate\Database\Seeder;

class TugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // TUGAS 1a: Membuat 3 kategori artikel baru
        ArticleCategory::factory()->count(3)->create();

        // TUGAS 1b & 1c: Membuat 30 artikel dengan kategori acak
        // dan menambahkan 10-20 komentar acak pada setiap artikel
        Article::factory()->count(30)
            ->has(
                ArticleComment::factory()->count(rand(10, 20)),
                'comments'
            )
            ->create();
    }
}
