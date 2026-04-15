<?php

namespace App\Controller;

use App\Repository\ArticleRepository;
use App\Repository\CommentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'app_admin')]
    public function index(ArticleRepository $articleRepository, CommentRepository $commentRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $totalArticles = $articleRepository->count([]);
        $publishedArticles = $articleRepository->count(['status' => 'PUBLISHED']);
        $submittedArticles = $articleRepository->count(['status' => 'SUBMITTED']);
        $totalComments = $commentRepository->count([]);

        $pendingArticles = $articleRepository->findBy(
            ['status' => 'SUBMITTED'],
            ['createdAt' => 'DESC']
        );

        return $this->render('admin/index.html.twig', [
            'totalArticles' => $totalArticles,
            'publishedArticles' => $publishedArticles,
            'submittedArticles' => $submittedArticles,
            'totalComments' => $totalComments,
            'pendingArticles' => $pendingArticles,
        ]);
    }
}