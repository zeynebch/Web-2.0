<?php

namespace App\Repository;

use App\Entity\Book;
use App\Entity\Author;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    /**
     * Compte le nombre total de livres - Version DQL
     */
    public function countBooksDQL(): int
    {
        $entityManager = $this->getEntityManager();
        
        $dql = "SELECT COUNT(b.id) FROM App\Entity\Book b";
        $query = $entityManager->createQuery($dql);
        
        return (int) $query->getSingleScalarResult();
    }

    /**
     * Compte le nombre total de livres - Version QueryBuilder
     */
    public function countBooksQB(): int
    {
        return $this->createQueryBuilder('b')
            ->select('COUNT(b.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Trouve les livres par auteur - Version DQL
     */
    public function findBooksByAuthorDQL(int $authorId): array
    {
        $entityManager = $this->getEntityManager();
        
        $dql = "SELECT b FROM App\Entity\Book b 
                WHERE b.author = :authorId 
                ORDER BY b.title ASC";
                
        $query = $entityManager->createQuery($dql)
            ->setParameter('authorId', $authorId);
            
        return $query->getResult();
    }

    /**
     * Trouve les livres par auteur - Version QueryBuilder
     */
    public function findBooksByAuthorQB(int $authorId): array
    {
        return $this->createQueryBuilder('b')
            ->where('b.author = :authorId')
            ->setParameter('authorId', $authorId)
            ->orderBy('b.title', 'ASC')
            ->getQuery()
            ->getResult();
    }
}