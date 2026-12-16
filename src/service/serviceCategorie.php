<?php 

namespace App\service;

use App\interface\depotCategorieInterface;
use App\exception\CategorieNotFoundException;

class ServiceCategorie
{
    public function __construct (
        private depotCategorieInterface $repository
    ) {
    }

    public function getCategorie(int $id): array
    {

    $idValide = $this->repository->findById($id);

        if($idValide === null)
        {
            throw new CategorieNotFoundException (
            " Identifiant inexistant "
            );
        }
        return $idValide;
    }

    public function getAllCategories(): array
    {
        return $this->repository->findAll();
    }

    public function deleteCategorie(int $id): bool
    {
        $verifDelete = $this->repository->delete($id);

        if($verifDelete === false)
        {
            throw new CategorieNotFoundException (
            " Categorie introuvable"
            );
        }
        return $verifDelete;
    }
}

?>