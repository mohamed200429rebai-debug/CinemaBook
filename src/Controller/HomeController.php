<?php
namespace App\Controller;

use App\Repository\MovieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(MovieRepository $movies): Response
    {
        return $this->render('client/home.html.twig', ['movies' => $movies->findBy(['isActive' => true], ['id' => 'DESC'])]);
    }
}
