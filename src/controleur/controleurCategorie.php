<?php 

namespace App\controleur;

use App\service\serviceCategorie;

class CategorieControleur
{
    public function __construct (
        private serviceCategorie $serviceCategorie
    ) {
    }

    public function index(): array
    {
        return $this->serviceCategorie->getAllCategories();
    }

    public function afficherDetail(int $id): array
    {
        return $this->serviceCategorie->getCategorie($id);

    }

}
?>