<?php 

namespace App\entite;

abstract class Categorie
{

    protected ?int $id = null;
    protected string $nom;

    public function __construct(

        string $nom
    ) {
        $this->nom = $nom;
    }

    // GETTEURS

    public function getId(): ?int
    {
        return $this->id;

    }
    public function getNom(): string
    {
        return $this->nom;

    }

    // SETTEURS

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function afficheCategorie(): void
    {
        
        htmlspecialchars($this->nom);

    }

}

?>