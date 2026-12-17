<?php 

namespace App\controleur;

use App\service\serviceUser;
use App\entite\Compte;

class UserControleur
{
    public function __construct (
        private serviceUser $serviceUser
    ) {
    }

    public function index(): array
    {
        return $this->serviceUser->getAllUsers();
    }

    public function afficherDetail(int $id): array
    {
        $User = $this->serviceUser->getUser($id);

        if ($User['user_id'] !== $_SESSION['user']['id']) { // Compare l'id du user du User avec l'id de la session pour voir si il correspondent et peut être vu par celui-ci
            throw new \RuntimeException("Accès interdit à ce User.");
        }

        return $User;
    }
    
    public function creerUser(
            string $pseudo,
            string $email,
            string $mdp,
        ): Compte
    {
        return $this->serviceUser->creerUser($pseudo,$email,$mdp);
    }

    public function deleteUser(int $id): void
    {
        $this->serviceUser->deleteUser($id);
    }

}
?>