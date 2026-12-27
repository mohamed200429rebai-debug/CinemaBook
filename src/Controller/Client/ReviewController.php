<?php
namespace App\Controller\Client;

use App\Entity\Review;
use App\Repository\MovieRepository;
use App\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/account/reviews')]
class ReviewController extends AbstractController
{
    #[Route('', name: 'client_review_index')]
    public function index(ReviewRepository $repo) { return $this->render('client/review/index.html.twig', ['reviews'=>$repo->findBy(['user'=>$this->getUser()], ['createdAt'=>'DESC'])]); }

    #[Route('/new/{id}', name: 'client_review_new', methods: ['GET','POST'])]
    public function new(int $id, Request $request, MovieRepository $movies, EntityManagerInterface $em)
    {
        $movie = $movies->find($id); if (!$movie) throw $this->createNotFoundException();
        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('review_'.$id, (string)$request->request->get('_token'))) throw $this->createAccessDeniedException();
            $rating = (int)$request->request->get('rating'); $comment = trim((string)$request->request->get('comment'));
            if ($rating < 1 || $rating > 5 || $comment === '' || mb_strlen($comment) > 1200) {
                $this->addFlash('error','Note ou commentaire invalide.'); return $this->redirectToRoute('client_review_new',['id'=>$id]);
            }
            $review = (new Review())->setUser($this->getUser())->setMovie($movie)->setRating($rating)->setComment($comment);
            $em->persist($review); $em->flush();
            return $this->redirectToRoute('client_review_index');
        }
        return $this->render('client/review/new.html.twig', ['movie'=>$movie]);
    }

    #[Route('/{id}/edit', name: 'client_review_edit', methods: ['GET','POST'])]
    public function edit(Review $review, Request $request, EntityManagerInterface $em)
    {
        if ($review->getUser() !== $this->getUser()) throw $this->createAccessDeniedException();
        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('edit_review_'.$review->getId(), (string)$request->request->get('_token'))) throw $this->createAccessDeniedException();
            $rating = (int)$request->request->get('rating');
            $comment = trim((string)$request->request->get('comment'));
            if ($rating < 1 || $rating > 5 || $comment === '' || mb_strlen($comment) > 1200) {
                $this->addFlash('error', 'Note ou commentaire invalide.');
                return $this->redirectToRoute('client_review_edit', ['id'=>$review->getId()]);
            }
            $review->setRating($rating)->setComment($comment);
            $em->flush();
            $this->addFlash('success', 'Avis modifié.');
            return $this->redirectToRoute('client_review_index');
        }
        return $this->render('client/review/edit.html.twig', ['review'=>$review]);
    }

    #[Route('/{id}/delete', name: 'client_review_delete', methods: ['POST'])]
    public function delete(Review $review, Request $request, EntityManagerInterface $em)
    {
        if ($review->getUser() !== $this->getUser()) throw $this->createAccessDeniedException();
        if (!$this->isCsrfTokenValid('delete_review_'.$review->getId(), (string)$request->request->get('_token'))) throw $this->createAccessDeniedException();
        $em->remove($review); $em->flush();
        return $this->redirectToRoute('client_review_index');
    }
}
