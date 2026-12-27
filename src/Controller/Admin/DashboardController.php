<?php
namespace App\Controller\Admin;

use App\Repository\MovieRepository;
use App\Repository\ScreeningRepository;
use App\Repository\ReservationRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/admin', name: 'admin_dashboard')]
    public function index(MovieRepository $movies, ScreeningRepository $screenings, ReservationRepository $reservations, UserRepository $users)
    {
        return $this->render('admin/dashboard.html.twig', [
            'movieCount'=>$movies->count([]), 'screeningCount'=>$screenings->count([]),
            'reservationCount'=>$reservations->count([]), 'userCount'=>$users->count([]),
        ]);
    }
}
