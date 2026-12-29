<?php

namespace Database\Seeders;

use App\Models\Journey;
use Illuminate\Database\Seeder;

class JourneySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Journey::query()->delete();

        Journey::insert([
            [
                'title' => 'Data Engineering, IA & 10000 Codeurs',
                'period' => 'En cours (2026)',
                'organization' => 'FORCE-N / 10000 Codeurs',
                'description' => "Formation en Data Engineering sur la plateforme FORCE-N, où je continue de me former aux divers métiers de l'Intelligence Artificielle. En parallèle, je suis fier d'être Ambassadeur de 10000 Codeurs, où je bénéficie d'un accompagnement personnalisé vers le métier de Data Scientist.",
                'color' => 'blue',
                'icon' => 'briefcase',
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Spécialisation en Machine Learning',
                'period' => '2025',
                'organization' => 'Orange Digital Center',
                'description' => "Apprentissage intensif et pratique des algorithmes d'apprentissage automatique (Machine Learning) au sein d'Orange Digital Center au Burkina Faso. Une étape cruciale qui a renforcé ma capacité à concevoir des modèles prédictifs et d'automatisation.",
                'color' => 'indigo',
                'icon' => 'bolt',
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Stagiaire Développeur full-Stack',
                'period' => 'Stage Pro (3 Mois)',
                'organization' => 'Ministère - MCCAT',
                'description' => "Immersion professionnelle au sein du Ministère de la Communication, de la Culture, des Arts et du Tourisme. Une expérience pratique enrichissante qui m'a permis de travailler sur des cas concrets de développement d'une plateforme web destinée à la promotion des acteurs des Arts visuels et de la scène du Burkina Faso.",
                'color' => 'teal',
                'icon' => 'briefcase',
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Licence en Informatique (SI & Réseaux)',
                'period' => 'Diplômé',
                'organization' => 'Univ. Thomas SANKARA',
                'description' => "Obtention de ma licence avec une spécialisation pointue en Systèmes d'Information et Réseaux. Un solide bagage universitaire constituant le socle de mes compétences techniques, d'architecture et de logique algorithmique.",
                'color' => 'gray',
                'icon' => 'academic',
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
