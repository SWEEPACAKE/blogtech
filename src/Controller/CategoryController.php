<?php

namespace App\Controller;

use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CategoryController extends AbstractController
{
    #[Route('/category/{slug}', name: 'app_category')]
    public function index(string $slug, CategoryRepository $categoryRepo, ArticleRepository $articleRepo): Response
    {

        $category = $categoryRepo->findOneBy(['slug' => $slug]);

        if(!$category) {
            throw $this->createNotFoundException('Cette catégorie n\'existe pas');
        }

        $articles = $articleRepo->findByCategoryOrderedByCreatedAtDesc($category);

        return $this->render('home/index.html.twig', [
            'listeArticles' => $articles
        ]);
    }
}
