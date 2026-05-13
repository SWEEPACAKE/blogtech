<?php

namespace App\Controller;

use App\Repository\ArticleRepository;
use App\Repository\CommentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ArticleController extends AbstractController
{
    #[Route('/article{id}', name: 'app_article_detail')]
    public function detail(int $id, ArticleRepository $articleRepo, CommentRepository $commentRepo): Response
    {

        $article = $articleRepo->find($id);
        
        if(!$article) {
            throw $this->createNotFoundException('Cet article n\'existe pas');
        }

        return $this->render('article/detail.html.twig', [
            'article' => $article, 
            'comments' => $commentRepo->findApprovedCommentsByArticleOrderedByCreatedAtDesc($article)
        ]);
    }
}
