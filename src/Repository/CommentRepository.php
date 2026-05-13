<?php

namespace App\Repository;

use App\Entity\Article;
use App\Entity\Comment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Comment>
 */
class CommentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Comment::class);
    }

    public function findApprovedCommentsByArticleOrderedByCreatedAtDesc(Article $article) {
        return $this->createQueryBuilder('c')
        ->where('c.article = :article')
        ->andWhere('c.approved = true')
        ->setParameter('article', $article)
        ->orderBy('c.createdAt', 'DESC')
        ->getQuery()
        ->getResult();
    }
}
