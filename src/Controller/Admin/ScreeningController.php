<?php
namespace App\Controller\Admin;

use App\Entity\Screening;
use App\Repository\ScreeningRepository;
use App\Repository\MovieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/screenings')]
class ScreeningController extends AbstractController
{
    #[Route('', name: 'admin_screening_index')]
    public function index(ScreeningRepository $repo) { return $this->render('admin/screening/index.html.twig', ['screenings'=>$repo->findBy([], ['startsAt'=>'ASC'])]); }

    #[Route('/new', name: 'admin_screening_new', methods: ['GET','POST'])]
    #[Route('/{id}/edit', name: 'admin_screening_edit', methods: ['GET','POST'])]
    public function form(Request $request, EntityManagerInterface $em, MovieRepository $movies, ?Screening $screening = null)
    {
        $screening ??= new Screening();
        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('screening_form', (string)$request->request->get('_token'))) throw $this->createAccessDeniedException();
            $movie = $movies->find((int)$request->request->get('movie'));
            if (!$movie) { $this->addFlash('error','Film invalide.'); return $this->redirectToRoute('admin_screening_index'); }
            $screening->setMovie($movie);
            $screening->setStartsAt(new \DateTime((string)$request->request->get('startsAt')));
            $screening->setRoom(trim((string)$request->request->get('room')));
            $screening->setTicketPrice((int)$request->request->get('ticketPrice'));
            $screening->setTotalSeats((int)$request->request->get('totalSeats'));
            $em->persist($screening); $em->flush();
            $this->addFlash('success','Séance enregistrée.');
            return $this->redirectToRoute('admin_screening_index');
        }
        return $this->render('admin/screening/form.html.twig', ['screening'=>$screening, 'movies'=>$movies->findAll()]);
    }

    #[Route('/{id}/delete', name: 'admin_screening_delete', methods: ['POST'])]
    public function delete(Screening $screening, Request $request, EntityManagerInterface $em)
    {
        if (!$this->isCsrfTokenValid('delete_screening_'.$screening->getId(), (string)$request->request->get('_token'))) throw $this->createAccessDeniedException();
        if (!$screening->getReservations()->isEmpty()) { $this->addFlash('error','Impossible de supprimer une séance qui possède des réservations.'); return $this->redirectToRoute('admin_screening_index'); }
        $em->remove($screening); $em->flush();
        return $this->redirectToRoute('admin_screening_index');
    }
}
