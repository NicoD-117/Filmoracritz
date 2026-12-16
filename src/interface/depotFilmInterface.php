<?php 

namespace App\interface;

use App\entite\Film;


interface depotFilmInterface
{
    
    public function create( Film $film ): Film;
    
    public function findById (int $id): ? array ;

    public function findAll (): array ;

    public function update(Film $Film): Film;

    public function delete (int $id): bool ;

}

?>