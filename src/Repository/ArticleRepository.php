<?php

namespace App\Repository;

use App\Entity\Article;
use App\Entity\Category;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Article>
 */
class ArticleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Article::class);
    }

    public function getArticleByCreatedAtDesc() {

        return $this->createQueryBuilder('a')
        ->orderBy('a.createdAt', 'DESC')
        ->getQuery()
        ->getResult();

    }

    public function findByCategoryOrderedByCreatedAtDesc(Category $category) {
        return $this->createQueryBuilder('a')
        ->join('a.categories', 'c')
        ->andWhere('c = :category')
        ->setParameter('category', $category)
        ->orderBy('a.createdAt', 'DESC')
        ->getQuery()
        ->getResult();
    }

}
