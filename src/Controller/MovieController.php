<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MovieController extends AbstractController
{
    private array $movies = [
        ['id' => 1, 'title' => 'Крёстный отец', 'year' => 1974, 'description' => 'Эпическая криминальная драма о семье сицилийско-американского мафиози Доне Корлеоне. Фильм исследует темы власти, семьи, предательства и морального упадка, показывая, как сын Дона — Майкл Корлеоне — постепенно превращается из патриота и ветерана войны в безжалостного главу преступной империи.'],
        ['id' => 2, 'title' => 'Матрица', 'year' => 1999, 'description' => 'Программист узнаёт, что его реальность — это иллюзия, созданная разумными машинами, и присоединяется к борьбе за освобождение человечества.'],
        ['id' => 3, 'title' => 'Побег из Шоушенка', 'year' => 1994, 'description' => 'История о надежде, дружбе и стойкости духа заключённого Энди Дюфрейна, несправедливо осуждённого за убийство жены и её любовника.'],
    ];

    #[Route('/', name: 'home')]
    public function home(): Response
    {
        return $this->render('movie/index.html.twig', [
            'controller_name' => 'MovieController',
            'movies' => $this->movies
        ]);
    }

    #[Route('/{id}', name: 'movie_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {

            $movie = null;
            foreach ($this->movies as $m) {
                if ($m['id'] === $id) {
                    $movie = $m;
                    break;
                }
            }

            // if (!$movie) {
            //     echo('Фильм не найден');
            // }

            return $this->render('movie/show.html.twig', [
                'movie' => $movie,
            ]);
        
    }

    #[Route('/random', name: 'movie_random')]
    public function random(): Response
    {
        $randomMovie = $this->movies[array_rand($this->movies)];
        
        return $this->render('movie/show.html.twig', [
            'movie' => $randomMovie,
        ]);

    }
}
