<?php 

namespace App\controleur;

use App\service\serviceFilm;

class FilmControleur
{
    public function __construct (
        private serviceFilm $serviceFilm
    ) {
    }

    public function index(): array
    {
        return $this->serviceFilm->getAllFilms();
    }

    public function afficherDetail(int $id): array
    {
        return $this->serviceFilm->getFilm($id);

    }

}
?>