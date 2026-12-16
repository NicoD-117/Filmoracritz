<?php 

namespace App\interface;

use App\entite\Critique;


interface depotCritiqueInterface
{
    
    public function create( Critique $critique ): Critique;
    
    public function findById (int $id): ? array ;

    public function findAll (): array ;

    public function findByUserId(int $user_id): array;

    public function update(Critique $Critique): Critique;

    public function delete (int $id): bool ;

}

?>