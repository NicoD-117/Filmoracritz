<?php

namespace App\entite;


class Administrateur extends User
{
    public function getRole (): string
    {
        return "admin";
    }

    public function peutGererUser (): bool
    {
        return true ;
    }
}
?>