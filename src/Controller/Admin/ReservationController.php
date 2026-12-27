<?php
namespace App\Controller\Admin;

use App\Entity\Reservation;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class ReservationController extends AbstractController
{
    #[Route('/admin/reservations', name: 'admin_reservation_index')]
    public function index(ReservationRepository $repo) { return $this->render('admin/reservation/index.html.twig', ['reservations'=>$repo->findBy([], ['createdAt'=>'DESC'])]); }

    #[Route('/admin/reservations/{id}/status', name: 'admin_reservation_status', methods: ['POST'])]
    public function status(Reservation $reservation, Request $request, EntityManagerInterface $em)
    {
        if (!$this->isCsrfTokenValid('status_'.$reservation->getId(), (string)$request->request->get('_token'))) throw $this->createAccessDeniedException();
        $status = (string)$request->request->get('status');
        if (in_array($status, ['Confirmée','Refusée','En attente'], true)) { $reservation->setStatus($status); $em->flush(); }
        return $this->redirectToRoute('admin_reservation_index');
    }
}
