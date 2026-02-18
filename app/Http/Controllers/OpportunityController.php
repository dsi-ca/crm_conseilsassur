<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OpportunityController extends Controller
{
    // Statuts disponibles
    private $statuts = ['Reporter', 'Poursuivre', 'Perdu', 'Gagné', 'Rendez-vous'];

    // Fonction pour obtenir un statut aléatoire
    private function getRandomStatus()
    {
        return $this->statuts[array_rand($this->statuts)];
    }

    //
    public function dataOpportunity()
    {
        return [
            (object)['id' => 1, 'immatriculation' => 'IM-001', 'nom_prenom' => 'Ahmed Ben Ali', 'date_echeance' => '2026-03-15', 'date_relance' => '2026-02-15', 'telephone1' => '+216 98 123 456', 'telephone2' => '+216 71 234 567', 'date_affectation' => '2024-01-15', 'argent_charge' => 5000, 'statut' => $this->getRandomStatus(), 'observation' => 'Première prise de contact lors du salon', 'canal' => 'Visite', 'argent_terrain' => 2500],
            (object)['id' => 23, 'immatriculation' => 'IM-023', 'nom_prenom' => 'Sami Ben Marzouk', 'date_echeance' => '2026-02-15', 'date_relance' => '2026-01-15', 'telephone1' => '+216 91 456 789', 'telephone2' => '+216 71 456 789', 'date_affectation' => '2025-04-10', 'argent_charge' => 4700, 'statut' => $this->getRandomStatus(), 'observation' => 'Intégration avec systèmes legacy', 'canal' => 'Email', 'argent_terrain' => 2350],
            (object)['id' => 24, 'immatriculation' => 'IM-024', 'nom_prenom' => 'Mona Tekaya', 'date_echeance' => '2026-03-22', 'date_relance' => '2026-02-22', 'telephone1' => '+216 92 567 890', 'telephone2' => '+216 71 567 890', 'date_affectation' => '2025-04-20', 'argent_charge' => 6300, 'statut' => $this->getRandomStatus(), 'observation' => 'Ajustements demandés par client', 'canal' => 'Visite', 'argent_terrain' => 3150],
            (object)['id' => 25, 'immatriculation' => 'IM-025', 'nom_prenom' => 'Walid Oueslati', 'date_echeance' => '2026-04-30', 'date_relance' => '2026-03-30', 'telephone1' => '+216 93 678 901', 'telephone2' => '+216 71 678 901', 'date_affectation' => '2025-05-01', 'argent_charge' => 8900, 'statut' => $this->getRandomStatus(), 'observation' => 'Meilleur prospect du trimestre', 'canal' => 'Réunion', 'argent_terrain' => 4450],
            (object)['id' => 26, 'immatriculation' => 'IM-026', 'nom_prenom' => 'Ines Gharbi', 'date_echeance' => '2026-05-18', 'date_relance' => '2026-04-18', 'telephone1' => '+216 94 789 012', 'telephone2' => '+216 71 789 012', 'date_affectation' => '2025-05-10', 'argent_charge' => 4300, 'statut' => $this->getRandomStatus(), 'observation' => 'Renouvellement garanti 2 ans', 'canal' => 'SMS', 'argent_terrain' => 2150],
            (object)['id' => 27, 'immatriculation' => 'IM-027', 'nom_prenom' => 'Adel Bsaies', 'date_echeance' => '2026-06-25', 'date_relance' => '2026-05-25', 'telephone1' => '+216 95 890 123', 'telephone2' => '+216 71 890 123', 'date_affectation' => '2025-05-20', 'argent_charge' => 7600, 'statut' => $this->getRandomStatus(), 'observation' => 'Évaluation concurrence en cours', 'canal' => 'Email', 'argent_terrain' => 3800],
            (object)['id' => 28, 'immatriculation' => 'IM-028', 'nom_prenom' => 'Hedia Kaabia', 'date_echeance' => '2026-07-30', 'date_relance' => '2026-06-30', 'telephone1' => '+216 96 901 234', 'telephone2' => '+216 71 901 234', 'date_affectation' => '2025-06-01', 'argent_charge' => 5200, 'statut' => $this->getRandomStatus(), 'observation' => 'Support premium inclus', 'canal' => 'Appel vidéo', 'argent_terrain' => 2600],
            (object)['id' => 29, 'immatriculation' => 'IM-029', 'nom_prenom' => 'Farah Baccouch', 'date_echeance' => '2026-08-15', 'date_relance' => '2026-07-15', 'telephone1' => '+216 97 012 345', 'telephone2' => '+216 71 012 345', 'date_affectation' => '2025-06-10', 'argent_charge' => 6800, 'statut' => $this->getRandomStatus(), 'observation' => 'Milestone 1 atteint', 'canal' => 'Téléphone', 'argent_terrain' => 3400],
            (object)['id' => 30, 'immatriculation' => 'IM-030', 'nom_prenom' => 'Saber Mansour', 'date_echeance' => '2026-09-20', 'date_relance' => '2026-08-20', 'telephone1' => '+216 98 123 456', 'telephone2' => '+216 71 123 456', 'date_affectation' => '2025-06-20', 'argent_charge' => 3800, 'statut' => $this->getRandomStatus(), 'observation' => 'Budget repoussé à Q3', 'canal' => 'Visite', 'argent_terrain' => 1900],
            (object)['id' => 31, 'immatriculation' => 'IM-031', 'nom_prenom' => 'Mariam Gaid', 'date_echeance' => '2026-10-28', 'date_relance' => '2026-09-28', 'telephone1' => '+216 99 234 567', 'telephone2' => '+216 71 234 567', 'date_affectation' => '2025-07-01', 'argent_charge' => 7300, 'statut' => $this->getRandomStatus(), 'observation' => 'Cas d\'usage multiplié identifié', 'canal' => 'Email', 'argent_terrain' => 3650],
            (object)['id' => 32, 'immatriculation' => 'IM-032', 'nom_prenom' => 'Khalief Ferchichi', 'date_echeance' => '2026-11-22', 'date_relance' => '2026-10-22', 'telephone1' => '+216 90 345 678', 'telephone2' => '+216 71 345 678', 'date_affectation' => '2025-07-10', 'argent_charge' => 5900, 'statut' => $this->getRandomStatus(), 'observation' => 'Implémentation achevée', 'canal' => 'Réunion', 'argent_terrain' => 2950],
            (object)['id' => 33, 'immatriculation' => 'IM-033', 'nom_prenom' => 'Zina Ben Hadj', 'date_echeance' => '2026-12-30', 'date_relance' => '2026-11-30', 'telephone1' => '+216 91 456 789', 'telephone2' => '+216 71 456 789', 'date_affectation' => '2025-07-20', 'argent_charge' => 8600, 'statut' => $this->getRandomStatus(), 'observation' => 'Négociation rabais en cours', 'canal' => 'SMS', 'argent_terrain' => 4300],
            (object)['id' => 34, 'immatriculation' => 'IM-034', 'nom_prenom' => 'Hicham Souissi', 'date_echeance' => '2026-01-25', 'date_relance' => '2025-12-25', 'telephone1' => '+216 92 567 890', 'telephone2' => '+216 71 567 890', 'date_affectation' => '2025-08-01', 'argent_charge' => 4600, 'statut' => $this->getRandomStatus(), 'observation' => 'Migration données en cours', 'canal' => 'Appel vidéo', 'argent_terrain' => 2300],
            (object)['id' => 35, 'immatriculation' => 'IM-035', 'nom_prenom' => 'Nesrine Jalel', 'date_echeance' => '2026-02-20', 'date_relance' => '2026-01-20', 'telephone1' => '+216 93 678 901', 'telephone2' => '+216 71 678 901', 'date_affectation' => '2025-08-10', 'argent_charge' => 7000, 'statut' => $this->getRandomStatus(), 'observation' => 'Client référent acquis', 'canal' => 'Téléphone', 'argent_terrain' => 3500],
            (object)['id' => 36, 'immatriculation' => 'IM-036', 'nom_prenom' => 'Slim Masmoudi', 'date_echeance' => '2026-03-28', 'date_relance' => '2026-02-28', 'telephone1' => '+216 94 789 012', 'telephone2' => '+216 71 789 012', 'date_affectation' => '2025-08-20', 'argent_charge' => 5400, 'statut' => $this->getRandomStatus(), 'observation' => 'Délai de réflexion demandé', 'canal' => 'Email', 'argent_terrain' => 2700],
            (object)['id' => 37, 'immatriculation' => 'IM-037', 'nom_prenom' => 'Wafa Hamidaoui', 'date_echeance' => '2026-05-05', 'date_relance' => '2026-04-05', 'telephone1' => '+216 95 890 123', 'telephone2' => '+216 71 890 123', 'date_affectation' => '2025-09-01', 'argent_charge' => 8700, 'statut' => $this->getRandomStatus(), 'observation' => 'Projet transformatif en vue', 'canal' => 'Visite', 'argent_terrain' => 4350],
     
        ];
    }

    public function createOpportunity()
    {
        return view('opportunity.create');
    }


    public function editOpportunity($id = null)
    {
        //$opportunity = collect($this->dataOpportunity())->firstWhere('id', $id);
        //if (!$opportunity) {
          //  abort(404, 'Opportunité non trouvée');
        //}
        return view('opportunity.edit');
    }   

    public function listOpportunity()
    {
        $opportunities = $this->dataOpportunity();
        $totalOpportunities = count($opportunities);
        return view('opportunity.list', compact('opportunities', 'totalOpportunities'));
    }

    public function opportunityGoBackup()
    {
        $opportunities = $this->dataOpportunity();
        $totalOpportunities = count($opportunities);
        return view('opportunity.goBackup', compact('opportunities', 'totalOpportunities'));
    }
}
