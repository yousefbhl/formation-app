<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Formation;
use App\Models\FormationSession;
use App\Models\User;
use Illuminate\Database\Seeder;

class FormationSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::first();
        $trainer  = User::role('formateur')->first();

        $formations = [
            [
                'category_id'           => $category->id,
                'title_fr'              => 'Marketing Digital Avancé',
                'title_en'              => 'Advanced Digital Marketing',
                'short_description_fr'  => 'Maîtrisez les outils du marketing digital moderne.',
                'short_description_en'  => 'Master the tools of modern digital marketing.',
                'description_fr'        => 'Une formation complète sur le SEO, SEM, Social Media et Email Marketing.',
                'description_en'        => 'A complete training on SEO, SEM, Social Media and Email Marketing.',
                'price'                 => 2500.00,
                'duration'             => 40,
                'level'                => 'intermediate',
                'status'               => 'published',
                'published_at'         => now(),
            ],
            [
                'category_id'           => $category->id,
                'title_fr'              => 'Laravel pour Débutants',
                'title_en'              => 'Laravel for Beginners',
                'short_description_fr'  => 'Apprenez Laravel de zéro.',
                'short_description_en'  => 'Learn Laravel from scratch.',
                'description_fr'        => 'Formation pratique sur Laravel 10 avec projets réels.',
                'description_en'        => 'Practical training on Laravel 10 with real projects.',
                'price'                 => 1800.00,
                'duration'             => 30,
                'level'                => 'beginner',
                'status'               => 'published',
                'published_at'         => now(),
            ],
        ];

        foreach ($formations as $data) {
            $formation = Formation::firstOrCreate(['title_fr' => $data['title_fr']], $data);

            FormationSession::firstOrCreate(
                ['formation_id' => $formation->id],
                [
                    'trainer_id'   => $trainer->id,
                    'start_date'   => now()->addDays(7),
                    'end_date'     => now()->addDays(14),
                    'capacity'     => 20,
                    'mode'         => 'online',
                    'status'       => 'scheduled',
                ]
            );
        }
    }
}
