<?php 

namespace App\service;

use App\interface\depotUserInterface;
use App\entite\Compte;
use InvalidArgumentException;
use App\exception\UserNotFoundException;

class ServiceUser
{
    public function __construct (
        private depotUserInterface $repository
    ) {
    }

    public function creerUser(
        string $pseudo,
        string $email,
        string $mdp,
    ): Compte
    {
        if(trim($pseudo) === '')
        {
            throw new InvalidArgumentException ("Pseudo invalide");
        }

        if(trim($email) === '')
        {
            throw new InvalidArgumentException (" Email invalide");
        }

        $compte = new Compte(
            $pseudo,
            $email,
            $mdp,
        );

        $this->repository->create($compte);
        return $compte;        
    }

    public function getUser(int $id): array
    {

    $idValide = $this->repository->findById($id);

        if($idValide === null)
        {
            throw new UserNotFoundException (
            " Identifiant inexistant "
            );
        }
        return $idValide;
    }

    public function getAllUsers(): array
    {
        return $this->repository->findAll();
    }

    public function deleteUser(int $id): bool
    {
        $verifDelete = $this->repository->delete($id);

        if($verifDelete === false)
        {
            throw new UserNotFoundException (
            " User introuvable"
            );
        }
        return $verifDelete;
    }
}

?>