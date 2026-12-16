<?php 

namespace App\entite;


class Critique
{
    protected ?int $id = null;
    protected string $titre;
    protected string $contenu;
    protected int $note;
    protected ?string $datecreation = null;
    private User $createur;

    public function __construct(
        string $titre,
        string $contenu,
        int $note,
        User $createur

    ) {
        $this->titre = $titre;
        $this->contenu = $contenu;
        $this->note = $note;
        $this->createur = $createur;
    }

    // Getteurs

    public function getId(): ? int
    {
        return $this->id;

    }
    public function getTitre(): string
    {
        return $this->titre;

    }
    public function getContenu(): string
    {
        return $this->contenu;

    }
    public function getNote(): int
    {
        return $this->note;

    }
    public function getDateCreation(): ? string
    {
        return $this->datecreation;

    }
    public function getCreateur(): User
    {
        return $this->createur;
    }

    // Setteurs

    public function setId(int $id): void
    {
        $this->id = $id;
    }
    public function setTitre(string $titre)
    {
        $this->titre = $titre;
    }
    public function setContenu(string $contenu): void
    {
        $this->contenu = $contenu;
    }
    public function setNote(int $note): void
    {
        $this->note = $note;
    }
    public function setDatecreation(string $dateCreation): void
    {
        $this->datecreation = $dateCreation;
    }


    public function afficheCritique(): void 
    {
        echo "<table>";

        echo "<tr>";
        echo "<td>" . htmlspecialchars((string) $this->id, ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($this->titre, ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($this->contenu, ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($this->note, ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($this->datecreation ?? "", ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($this->createur->getPseudo(), ENT_QUOTES, 'UTF-8') . "</td>";
        echo "</tr>";

        echo "</table>";
    }

    public function changerTitre(string $newTitre): void
    {
        $this->titre = $newTitre;
    }

    public function changerContenu(string $newContenu): void
    {
        $this->contenu = $newContenu;
    }

    public function changerNote(string $newNote): void
    {
        $this->note = $newNote;
    }

}

?>