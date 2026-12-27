<?php
namespace App\Controller\Client;

use App\Entity\Reservation;
use App\Repository\ReservationRepository;
use App\Repository\ScreeningRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/account/reservations')]
class ReservationController extends AbstractController
{
    #[Route('', name: 'client_reservation_index')]
    public function index(ReservationRepository $repo) { return $this->render('client/reservation/index.html.twig', ['reservations'=>$repo->findBy(['user'=>$this->getUser()], ['createdAt'=>'DESC'])]); }

    #[Route('/new/{id}', name: 'client_reservation_new', methods: ['GET','POST'])]
    public function new(int $id, Request $request, ScreeningRepository $screenings, EntityManagerInterface $em)
    {
        $screening = $screenings->find($id);
        if (!$screening) throw $this->createNotFoundException();
        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('reserve_'.$id, (string)$request->request->get('_token'))) throw $this->createAccessDeniedException();
            $qty = (int)$request->request->get('numberOfTickets');
            $reserved = 0;
            foreach ($screening->getReservations() as $r) if ($r->getStatus() !== 'Annulée') $reserved += $r->getNumberOfTickets();
            if ($qty < 1 || $qty > 10 || $reserved + $qty > $screening->getTotalSeats()) {
                $this->addFlash('error','Nombre de billets invalide ou places insuffisantes.');
                return $this->redirectToRoute('client_reservation_new', ['id'=>$id]);
            }
            $reservation = (new Reservation())->setUser($this->getUser())->setScreening($screening)->setNumberOfTickets($qty)->setTotalPrice($qty * $screening->getTicketPrice());
            $em->persist($reservation); $em->flush();
            $this->addFlash('success','Réservation créée !');
            return $this->redirectToRoute('client_reservation_index');
        }
        return $this->render('client/reservation/new.html.twig', ['screening'=>$screening]);
    }

    #[Route('/{id}/edit', name: 'client_reservation_edit', methods: ['GET','POST'])]
    public function edit(Reservation $reservation, Request $request, EntityManagerInterface $em)
    {
        if ($reservation->getUser() !== $this->getUser()) throw $this->createAccessDeniedException();
        if ($reservation->getStatus() !== 'En attente') {
            $this->addFlash('error', 'Seules les réservations en attente peuvent être modifiées.');
            return $this->redirectToRoute('client_reservation_index');
        }
        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('edit_reservation_'.$reservation->getId(), (string)$request->request->get('_token'))) throw $this->createAccessDeniedException();
            $qty = (int)$request->request->get('numberOfTickets');
            $screening = $reservation->getScreening();
            $alreadyReserved = 0;
            foreach ($screening->getReservations() as $other) {
                if ($other->getId() !== $reservation->getId() && $other->getStatus() !== 'Annulée') $alreadyReserved += $other->getNumberOfTickets();
            }
            if ($qty < 1 || $qty > 10 || $alreadyReserved + $qty > $screening->getTotalSeats()) {
                $this->addFlash('error', 'Nombre de billets invalide ou places insuffisantes.');
                return $this->redirectToRoute('client_reservation_edit', ['id'=>$reservation->getId()]);
            }
            $reservation->setNumberOfTickets($qty)->setTotalPrice($qty * $screening->getTicketPrice());
            $em->flush();
            $this->addFlash('success', 'Réservation mise à jour.');
            return $this->redirectToRoute('client_reservation_index');
        }
        return $this->render('client/reservation/edit.html.twig', ['reservation'=>$reservation]);
    }

    #[Route('/{id}/cancel', name: 'client_reservation_cancel', methods: ['POST'])]
    public function cancel(Reservation $reservation, Request $request, EntityManagerInterface $em)
    {
        if ($reservation->getUser() !== $this->getUser()) throw $this->createAccessDeniedException();
        if (!$this->isCsrfTokenValid('cancel_'.$reservation->getId(), (string)$request->request->get('_token'))) throw $this->createAccessDeniedException();
        if ($reservation->getStatus() === 'En attente') { $reservation->setStatus('Annulée'); $em->flush(); }
        return $this->redirectToRoute('client_reservation_index');
    }
}
