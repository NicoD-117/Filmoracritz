<?php 

namespace App\service;

use App\interface\depotCritiqueInterface;
use App\entite\Critique;
use App\entite\Compte;
use InvalidArgumentException;
use App\exception\CritiqueNotFoundException;

class ServiceCritique
{
    public function __construct (
        private depotCritiqueInterface $repository
    ) {
    }

    public function creerCritique(
        string $titre,
        string $contenue,
        int $note,
        Compte $client
    ): Critique
    {
        if(trim($titre) === '')
        {
            throw new InvalidArgumentException ("Titre invalide");
        }

        if(strlen(trim($contenue)) < 10)
        {
            throw new InvalidArgumentException ("Le contenue est trop courte");
        }

        $critique = new Critique(
            $titre,
            $contenue,
            $note,
            $client
        );

        $this->repository->create($critique);
        return $critique;        
    }

    public function getCritique(int $id): array
    {

    $idValide = $this->repository->findById($id);

        if($idValide === null)
        {
            throw new CritiqueNotFoundException (
            " Identifiant inexistant "
            );
        }
        return $idValide;
    }

    public function getAllCritiques(): array
    {
        return $this->repository->findAll();
    }

    public function deleteCritique(int $id): bool
    {
        $verifDelete = $this->repository->delete($id);

        if($verifDelete === false)
        {
            throw new CritiqueNotFoundException (
            " Critique introuvable"
            );
        }
        return $verifDelete;
    }


}

?>