<?php

namespace Database\Seeders;

use App\Models\Cours;
use App\Models\Enseignant;
use App\Models\Etudiant;
use App\Models\Question;
use App\Models\Rup;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $rupUser = User::create([
            'name' => 'RUP Test',
            'email' => 'rup@test.ci',
            'password' => 'password',
            'role' => 'rup',
        ]);
        Rup::create(['user_id' => $rupUser->id, 'nom' => 'RUP Test']);

        $enseignantA = Enseignant::create(['nom' => 'Enseignant A']);
        $enseignantB = Enseignant::create(['nom' => 'Enseignant B']);

        $coursReseaux = Cours::create(['intitule' => 'Réseaux informatiques', 'enseignant_id' => $enseignantA->id]);
        $coursBd = Cours::create(['intitule' => 'Bases de données', 'enseignant_id' => $enseignantB->id]);

        foreach ([1, 2, 3] as $i) {
            $user = User::create([
                'name' => "Étudiant $i",
                'email' => "etudiant$i@test.ci",
                'password' => 'password',
                'role' => 'etudiant',
            ]);
            $etudiant = Etudiant::create([
                'user_id' => $user->id,
                'matricule' => sprintf('ETU%03d', $i),
                'nom' => "Étudiant $i",
            ]);
            $etudiant->cours()->attach([$coursReseaux->id, $coursBd->id]);
        }

        $criteres = [
            'Maîtrise du sujet',
            'Clarté des explications',
            'Respect des horaires et du programme',
            'Disponibilité et écoute',
            'Qualité des supports de cours',
            'Interaction avec les étudiants',
            'Pertinence des évaluations et exercices',
            'Appréciation globale',
        ];
        foreach ($criteres as $ordre => $libelle) {
            Question::create(['libelle' => $libelle, 'ordre' => $ordre + 1, 'actif' => true]);
        }
    }
}