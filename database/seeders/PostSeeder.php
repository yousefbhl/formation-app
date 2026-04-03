<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::first();
        $author   = User::role('admin')->first();

        Post::firstOrCreate(['title_fr' => 'Les tendances du marketing digital en 2024'], [
            'category_id' => $category->id,
            'author_id'   => $author->id,
            'title_en'    => 'Digital Marketing Trends in 2024',
            'content_fr'  => 'Le marketing digital évolue rapidement. Voici les tendances à suivre cette année...',
            'content_en'  => 'Digital marketing is evolving rapidly. Here are the trends to follow this year...',
            'status'      => 'published',
            'published_at' => now(),
        ]);
    }
}
