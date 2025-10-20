<?php

namespace App\Controller;

use App\Entity\Book;
use App\Entity\Author;
use App\Form\BookType;
use App\Repository\BookRepository;
use App\Repository\AuthorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BookController extends AbstractController
{
    #[Route('/book', name: 'app_book')]
    public function index(BookRepository $bookRepo): Response
    {
        $books = $bookRepo->findAll();
        
        return $this->render('book/index.html.twig', [
            'books' => $books,
        ]);
    }

    #[Route('/book/add', name: 'add_book')]
    public function addBook(Request $request, EntityManagerInterface $em): Response
    {
        $book = new Book();
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);
        
        if($form->isSubmitted() && $form->isValid()){
            $em->persist($book);
            $em->flush();
            
            $this->addFlash('success', 'Book added successfully!');
            return $this->redirectToRoute('app_book');
        }
        
        return $this->render('book/add.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/book/update/{id}', name: 'update_book')]
    public function updateBook(Request $request, EntityManagerInterface $em, int $id): Response
    {
        $book = $em->getRepository(Book::class)->find($id);

        if (!$book) {
            $this->addFlash('error', 'Book not found.');
            return $this->redirectToRoute('app_book');
        }

        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);
        
        if($form->isSubmitted() && $form->isValid()){
            $em->flush();
            
            $this->addFlash('success', 'Book updated successfully!');
            return $this->redirectToRoute('app_book');
        }

        return $this->render('book/update.html.twig', [
            'form' => $form->createView(),
            'book' => $book,
        ]);
    }

    #[Route('/book/delete/{id}', name: 'delete_book')]
    public function deleteBook(EntityManagerInterface $em, int $id): Response
    {
        $book = $em->getRepository(Book::class)->find($id);

        if (!$book) {
            $this->addFlash('error', 'Book not found.');
            return $this->redirectToRoute('app_book');
        }

        $em->remove($book);
        $em->flush();
        
        $this->addFlash('success', 'Book deleted successfully!');
        return $this->redirectToRoute('app_book');
    }

    #[Route('/book/count', name: 'count_books')]
    public function getNbrBooks(BookRepository $bookRepo): Response
    {
        // Version avec DQL
        $countDQL = $bookRepo->countBooksDQL();
        
        // Version avec QueryBuilder
        $countQB = $bookRepo->countBooksQB();
        
        return $this->render('book/count.html.twig', [
            'count_dql' => $countDQL,
            'count_qb' => $countQB,
        ]);
    }

    #[Route('/book/author/{authorId}', name: 'books_by_author')]
    public function getBooksByAuthor(BookRepository $bookRepo, AuthorRepository $authorRepo, int $authorId): Response
    {
        $author = $authorRepo->find($authorId);
        
        if (!$author) {
            $this->addFlash('error', 'Author not found.');
            return $this->redirectToRoute('app_book');
        }

        // Version avec DQL
        $booksDQL = $bookRepo->findBooksByAuthorDQL($authorId);
        
        // Version avec QueryBuilder
        $booksQB = $bookRepo->findBooksByAuthorQB($authorId);
        
        return $this->render('book/by_author.html.twig', [
            'author' => $author,
            'books_dql' => $booksDQL,
            'books_qb' => $booksQB,
        ]);
    }
}