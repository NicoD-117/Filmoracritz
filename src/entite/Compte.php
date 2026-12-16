<?php

namespace App\entite;

class Compte extends User
{
    public function getRole (): string
    {
        return "critique";
    }

    public function peutCreerCritique(): bool
    {
        return true ;
    }
}
?>