<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\TimeEntry;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Clients
        $alpha = Client::create([
            'nom'     => 'Entreprise Alpha',
            'contact' => 'alice@alpha.com',
            'email'   => 'alice@alpha.com',
        ]);

        $beta = Client::create([
            'nom'     => 'Agence Beta',
            'contact' => 'bob@beta.com',
            'email'   => 'bob@beta.com',
        ]);

        // Utilisateurs
        $admin = User::create([
            'name'     => 'Jean Dupont',
            'email'    => 'jean@creaticket.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        $collaborateur = User::create([
            'name'     => 'Marie Courbois',
            'email'    => 'marie@creaticket.com',
            'password' => Hash::make('password'),
            'role'     => 'collaborateur',
        ]);

        $client = User::create([
            'name'      => 'Alice Alpha',
            'email'     => 'alice@alpha.com',
            'password'  => Hash::make('password'),
            'role'      => 'client',
            'client_id' => $alpha->id,
        ]);

        // Projets
        $projet1 = Project::create([
            'client_id'      => $alpha->id,
            'titre'          => 'Refonte Site Web',
            'heures_contrat' => 50,
            'taux_horaire'   => 85,
            'date_debut'     => '2026-01-01',
            'date_fin'       => '2026-06-30',
        ]);

        $projet2 = Project::create([
            'client_id'      => $beta->id,
            'titre'          => 'Application Mobile',
            'heures_contrat' => 30,
            'taux_horaire'   => 90,
            'date_debut'     => '2026-02-01',
            'date_fin'       => null,
        ]);

        // Tickets projet 1
        $ticket1 = Ticket::create([
            'project_id'   => $projet1->id,
            'user_id'      => $admin->id,
            'titre'        => 'Correction Header Mobile',
            'description'  => 'Le menu ne s\'ouvre pas sur iPhone.',
            'statut'       => 'en_cours',
            'priorite'     => 'haute',
            'type'         => 'inclus',
            'temps_estime' => 3,
        ]);

        $ticket2 = Ticket::create([
            'project_id'   => $projet1->id,
            'user_id'      => $admin->id,
            'titre'        => 'Ajout module Newsletter',
            'description'  => 'Demande client par email.',
            'statut'       => 'a_valider',
            'priorite'     => 'moyenne',
            'type'         => 'facturable',
            'temps_estime' => 5,
        ]);

        // Ticket projet 2
        $ticket3 = Ticket::create([
            'project_id'   => $projet2->id,
            'user_id'      => $collaborateur->id,
            'titre'        => 'Mise en place authentification',
            'description'  => 'Connexion via email + mot de passe.',
            'statut'       => 'nouveau',
            'priorite'     => 'urgent',
            'type'         => 'inclus',
            'temps_estime' => 8,
        ]);

        // Entrées de temps
        TimeEntry::create([
            'ticket_id'   => $ticket1->id,
            'user_id'     => $admin->id,
            'duree'       => 1.5,
            'date'        => '2026-04-01',
            'commentaire' => 'Analyse du bug',
        ]);

        TimeEntry::create([
            'ticket_id'   => $ticket1->id,
            'user_id'     => $admin->id,
            'duree'       => 0.75,
            'date'        => '2026-04-02',
            'commentaire' => 'Fix appliqué',
        ]);

        TimeEntry::create([
            'ticket_id'   => $ticket2->id,
            'user_id'     => $collaborateur->id,
            'duree'       => 2,
            'date'        => '2026-04-03',
            'commentaire' => 'Développement du module',
        ]);
    }
}