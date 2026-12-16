<?php 

namespace App\service;

use App\interface\depotFilmInterface;
use App\exception\FilmNotFoundException;

class ServiceFilm
{
    public function __construct (
        private depotFilmInterface $repository
    ) {
    }

    public function getFilm(int $id): array
    {

    $idValide = $this->repository->findById($id);

        if($idValide === null)
        {
            throw new FilmNotFoundException (
            " Identifiant inexistant "
            );
        }
        return $idValide;
    }

    public function getAllFilms(): array
    {
        return $this->repository->findAll();
    }

    public function deleteFilm(int $id): bool
    {
        $verifDelete = $this->repository->delete($id);

        if($verifDelete === false)
        {
            throw new FilmNotFoundException (
            " Film introuvable"
            );
        }
        return $verifDelete;
    }
}

?>