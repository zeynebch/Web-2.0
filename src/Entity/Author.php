<?php

namespace App\Controller;

use App\Entity\Author;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class AuthorController extends AbstractController
{
    #[Route('/author', name: 'app_author')]
    public function index(): Response
    {
        return $this->render('author/index.html.twig', [
            'controller_name' => 'AuthorController',
        ]);
    }

    
    #[Route('/author/add', name: 'add_author')]
    public function addAuthor(EntityManagerInterface $em): Response
    {
        $author = new Author(); // créer un nouvel objet
        $author->setUsername('Zeyneb');
        $author->setEmail('zeyneb@gmail.com');

        $em->persist($author); // préparer à insérer
        $em->flush();          // exécuter la requête SQL

        return new Response('Auteur ajouté avec succès !');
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

        return new Response('Auteur supprimé avec succès !');
    }

    
    #[Route('/author/update/{id}', name: 'update_author')]
    public function updateAuthor(EntityManagerInterface $em, int $id): Response
    {
        $author = $em->getRepository(Author::class)->find($id);

        if (!$author) {
            return new Response('Auteur introuvable.');
        }

        $author->setUsername('Zeyneb Modifie');
        $author->setEmail('zeyneb.updated@gmail.com');

        $em->flush(); 

        return new Response('Auteur mis à jour ');
    }
}
