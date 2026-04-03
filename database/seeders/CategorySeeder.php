<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name_fr' => 'Marketing Digital',   'name_en' => 'Digital Marketing'],
            ['name_fr' => 'Développement Web',    'name_en' => 'Web Development'],
            ['name_fr' => 'Design Graphique',     'name_en' => 'Graphic Design'],
            ['name_fr' => 'Gestion de Projet',    'name_en' => 'Project Management'],
            ['name_fr' => 'Intelligence Artificielle', 'name_en' => 'Artificial Intelligence'],
            ['name_fr' => 'Cybersécurité',        'name_en' => 'Cybersecurity'],
            ['name_fr' => 'Finance & Comptabilité', 'name_en' => 'Finance & Accounting'],
            ['name_fr' => 'Ressources Humaines',  'name_en' => 'Human Resources'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['name_fr' => $cat['name_fr']], $cat);
        }
    }
}
