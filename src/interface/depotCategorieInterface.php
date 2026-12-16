<?php 

namespace App\interface;

use App\entite\Categorie;


interface depotCategorieInterface
{
    
    public function create( Categorie $categorie ): Categorie;
    
    public function findById (int $id): ? array ;

    public function findAll (): array ;

    public function update(Categorie $Categorie): Categorie;

    public function delete (int $id): bool ;

}

?>