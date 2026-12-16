<?php 

namespace App\interface;

use App\entite\Compte;


interface depotUserInterface
{
    
    public function create( Compte $user ): Compte;
    
    public function findById (int $id): ? array ;

    public function findAll (): array ;

    public function update(Compte $user): Compte;

    public function delete (int $id): bool ;

}

?>