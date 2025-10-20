<?php

namespace App\Controller;

use App\Entity\Author;
use App\Form\AuthorType;
use App\Repository\AuthorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class AuthorController extends AbstractController
{
    #[Route('/author', name: 'app_author')]
    public function index(AuthorRepository $authorRepo): Response
    {
        $authors = $authorRepo->findAll();
        
        return $this->render('author/index.html.twig', [
            'authors' => $authors,
        ]);
    }

    
    #[Route('/author/add', name: 'add_author')]
    public function addAuthor(Request $request, EntityManagerInterface $em): Response
    {
        $author = new Author(); 
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);
        
        if($form->isSubmitted() && $form->isValid()){
            $em->persist($author);
            $em->flush();
            return $this->redirectToRoute('app_author');
        }
        
        return $this->render('author/add.html.twig', [
            'f' => $form->createView()
        ]);
    }

    
    #[Route('/author/delete/{id}', name: 'delete_author')]
    public function deleteAuthor(EntityManagerInterface $em, int $id): Response
    {
        $author = $em->getRepository(Author::class)->find($id);

        if (!$author) {
            return new Response('Auteur introuvable.');
        }

        $em->remove($author);
        $em->flush();

        return $this->redirectToRoute('app_author');
    }

    
    #[Route('/author/update/{id}', name: 'update_author')]
    public function updateAuthor(Request $request, EntityManagerInterface $em, int $id): Response
    {
        $author = $em->getRepository(Author::class)->find($id);

        if (!$author) {
            return new Response('Auteur introuvable.');
        }

        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);
        
        if($form->isSubmitted() && $form->isValid()){
            $em->flush();
            return $this->redirectToRoute('app_author');
        }

        return $this->render('author/update.html.twig', [
            'f' => $form->createView()
        ]);
    }
}