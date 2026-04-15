<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ArticleRepository;

final class PublicArticleController extends AbstractController
{
    #[Route('/articles', name: 'app_public_article')]
public function index(ArticleRepository $articleRepository): Response
{
    $articles = $articleRepository->findBy(
        ['status' => 'PUBLISHED'],
        ['createdAt' => 'DESC']
    );

    return $this->render('public_article/index.html.twig', [
        'articles' => $articles,
    ]);
}
}
