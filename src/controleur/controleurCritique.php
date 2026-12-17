<?php 

namespace App\controleur;

use App\service\serviceCritique;
use App\entite\Critique;
use App\entite\Compte;

class CritiqueControleur
{
    public function __construct (
        private serviceCritique $serviceCritique
    ) {
    }

    public function index(): array
    {
        return $this->serviceCritique->getAllCritiques();
    }

    public function afficherDetail(int $id): array
    {
        $Critique = $this->serviceCritique->getCritique($id);

        if ($Critique['user_id'] !== $_SESSION['user']['id']) { // Compare l'id du Critique du Critique avec l'id de la session pour voir si il correspondent et peut être vu par celui-ci
            throw new \RuntimeException("Accès interdit à ce Critique.");
        }

        return $Critique;
    }
    
    public function creerCritique(
            string $titre,
            string $contenu,
            int $note,
            Compte $createur
        ): Critique
    {
        return $this->serviceCritique->creerCritique($titre,$contenu,$note,$createur);
    }

    public function deleteCritique(int $id): void
    {
        $this->serviceCritique->deleteCritique($id);
    }

}
?>