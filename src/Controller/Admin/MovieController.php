<?php
namespace App\Controller\Admin;

use App\Entity\Movie;
use App\Repository\MovieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/admin/movies')]
class MovieController extends AbstractController
{
    #[Route('', name: 'admin_movie_index')]
    public function index(MovieRepository $repo) { return $this->render('admin/movie/index.html.twig', ['movies'=>$repo->findAll()]); }

    #[Route('/new', name: 'admin_movie_new', methods: ['GET','POST'])]
    #[Route('/{id}/edit', name: 'admin_movie_edit', methods: ['GET','POST'])]
    public function form(Request $request, EntityManagerInterface $em, ValidatorInterface $validator, ?Movie $movie = null)
    {
        $movie ??= new Movie();
        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('movie_form', (string)$request->request->get('_token'))) throw $this->createAccessDeniedException();
            $movie->setTitle(trim((string)$request->request->get('title')));
            $movie->setDescription(trim((string)$request->request->get('description')));
            $movie->setGenre(trim((string)$request->request->get('genre')));
            $movie->setDuration((int)$request->request->get('duration'));
            $movie->setReleaseDate(new \DateTime((string)$request->request->get('releaseDate')));
            $movie->setIsActive($request->request->getBoolean('isActive'));
            /** @var UploadedFile|null $file */
            $file = $request->files->get('poster');
            if ($file) {
                if (!in_array($file->getMimeType(), ['image/jpeg','image/png','image/webp'], true) || $file->getSize() > 2 * 1024 * 1024) {
                    $this->addFlash('error', 'Image invalide (JPG, PNG ou WEBP, 2 Mo maximum).');
                    return $this->redirectToRoute('admin_movie_index');
                }
                $filename = bin2hex(random_bytes(12)).'.'.$file->guessExtension();
                $file->move($this->getParameter('kernel.project_dir').'/public/uploads/movies', $filename);
                $movie->setPoster($filename);
            }
            $errors = $validator->validate($movie);
            if (count($errors) > 0) {
                $this->addFlash('error', 'Veuillez vérifier les champs obligatoires.');
                return $this->render('admin/movie/form.html.twig', ['movie'=>$movie]);
            }
            $em->persist($movie); $em->flush();
            $this->addFlash('success', 'Film enregistré.');
            return $this->redirectToRoute('admin_movie_index');
        }
        return $this->render('admin/movie/form.html.twig', ['movie'=>$movie]);
    }

    #[Route('/{id}/delete', name: 'admin_movie_delete', methods: ['POST'])]
    public function delete(Movie $movie, Request $request, EntityManagerInterface $em)
    {
        if (!$this->isCsrfTokenValid('delete_movie_'.$movie->getId(), (string)$request->request->get('_token'))) throw $this->createAccessDeniedException();
        $em->remove($movie); $em->flush();
        $this->addFlash('success', 'Film supprimé.');
        return $this->redirectToRoute('admin_movie_index');
    }
}
