<?php

namespace App\Controller\Admin;

use App\Repository\ReviewRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/reviews')]
class ReviewController extends AbstractController
{
    #[Route('', name: 'admin_review_index', methods: ['GET'])]
    public function index(ReviewRepository $repo)
    {
        return $this->render('admin/review/index.html.twig', [
            'reviews' => $repo->findBy([], ['createdAt' => 'DESC']),
        ]);
    }
}