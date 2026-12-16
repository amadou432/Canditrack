<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class ApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $applications = [
            [
            'company' => 'Orange',
            'position' => 'Administrateur Réseau',
            'status' => 'envoyee',
            'applied_at' => '2026-11-13',
            'offer_url' => 'https://orangecareers.com/offre-alternance',
            'notes' => 'Relancer dans 7 jours',
            ],

            [
            'company' => 'BNP Paribas',
            'position' => 'Support IT',
            'status' => 'refusee',
            'applied_at' => '2026-11-21',
            'offer_url' => 'https://bnpcareers.com/offre-alternance',
            'notes' => 'Rechercher une autre offre adaptée',
            ],

            [
            'company' => 'Socotech',
            'position' => 'Dev Web',
            'status' => 'entretien',
            'applied_at' => '2026-11-09',
            'offer_url' => 'https://socotechcareers.com/offre-alternance',
            'notes' => 'Préparer l entretient',
            ],

            [
            'company' => 'Carrefour',
            'position' => 'Chef de projet',
            'status' => 'acceptee',
            'applied_at' => '2026-11-01',
            'offer_url' => 'https://carrefourcareers.com/offre-alternance',
            'notes' => 'Signer le contrat',
            ],

            [
            'company' => 'Air France',
            'position' => 'Assistant rh',
            'status' => 'a_preparer',
            'applied_at' => null,
            'offer_url' => null,
            'notes' => null,
            ],
        ];
        
        $user = User::updateOrCreate(
            ['email' => 'franck@test.com'],
            ['name' => 'Franck le boeuf', 'password' => 'carglass']
        );



        foreach ($applications as $application) {
           $user->applications()->updateOrCreate(
                ['company' => $application['company'], 'position' => $application['position']],
                ['status'=> $application['status'], 'applied_at' => $application['applied_at'], 'notes' => $application['notes'], 'offer_url' => $application['offer_url'] ]
            );
        }
    }
}
