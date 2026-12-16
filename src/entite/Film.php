<?php 

namespace App\entite;

abstract class Film 
{

    protected ?int $id = null;
    protected string $titre;

    public function __construct(

        string $titre
    ) {
        $this->titre = $titre;
    }

    // GETTEURS

    public function getId(): ?int
    {
        return $this->id;

    }
    public function getTitre(): string
    {
        return $this->titre;

    }

    // SETTEURS

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function afficheFilm(): void
    {
        
        htmlspecialchars($this->titre);

    }

}

?>