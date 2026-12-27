<?php

namespace App\Controller;

use App\Repository\MovieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MovieController extends AbstractController
{
    #[Route('/movies/{id}/screenings', name: 'client_movie_screenings', methods: ['GET'])]
    public function screenings(int $id, MovieRepository $movies): Response
    {
        $movie = $movies->find($id);

        if (!$movie || !$movie->isActive()) {
            throw $this->createNotFoundException('Film introuvable.');
        }

        $screenings = $movie->getScreenings()->toArray();

        usort($screenings, function ($a, $b) {
            return $a->getStartsAt() <=> $b->getStartsAt();
        });

        return $this->render('client/movie/screenings.html.twig', [
            'movie' => $movie,
            'screenings' => $screenings,
        ]);
    }
}