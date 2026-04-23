<?php

namespace App\Controller;

use App\Repository\ArticleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PublicArticleController extends AbstractController
{
    #[Route('/articles', name: 'app_public_article')]
    public function index(Request $request, ArticleRepository $articleRepository): Response
    {
        $search = $request->query->get('q');
        $page = max(1, $request->query->getInt('page', 1));
        $limit = 4;
        $offset = ($page - 1) * $limit;

        $queryBuilder = $articleRepository->createQueryBuilder('a')
            ->where('a.status = :status')
            ->setParameter('status', 'PUBLISHED')
            ->orderBy('a.createdAt', 'DESC');

        if ($search) {
            $queryBuilder
                ->andWhere('a.title LIKE :search OR a.content LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        $totalArticles = (clone $queryBuilder)
            ->select('COUNT(a.id)')
            ->getQuery()
            ->getSingleScalarResult();

        $articles = $queryBuilder
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        $totalPages = max(1, (int) ceil($totalArticles / $limit));

        return $this->render('public_article/index.html.twig', [
            'articles' => $articles,
            'search' => $search,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ]);
    }
}