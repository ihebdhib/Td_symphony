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

#[Route('/author')]
class AuthorController extends AbstractController
{
    #[Route('/', name: 'author_index', methods: ['GET'])]
    public function index(AuthorRepository $authorRepository): Response
    {
        return $this->render('author/index.html.twig', [
            'authors' => $authorRepository->findAll(),
        ]);
    }

    #[Route('/add-static', name: 'author_add_static', methods: ['GET'])]
    public function addStatic(EntityManagerInterface $entityManager): Response
    {
        $author = new Author();
        $author->setName('Auteur Statique');
        $author->setNbBooks(0);  // Explicit pour clarté
        $entityManager->persist($author);
        $entityManager->flush();

        $this->addFlash('success', 'Auteur ajouté avec succès !');

        return $this->redirectToRoute('author_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/new', name: 'author_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $author = new Author();
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($author);
            $entityManager->flush();

            return $this->redirectToRoute('author_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('author/new.html.twig', [
            'author' => $author,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'author_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Author $author, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('author_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('author/edit.html.twig', [
            'author' => $author,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'author_delete', methods: ['POST'])]
    public function delete(Request $request, Author $author, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$author->getId(), $request->request->get('_token'))) {
            $entityManager->remove($author);
            $entityManager->flush();
        }

        return $this->redirectToRoute('author_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/delete-empty', name: 'author_delete_empty', methods: ['GET'])]
    public function deleteEmptyAuthors(AuthorRepository $authorRepository, EntityManagerInterface $entityManager): Response
    {
        $emptyAuthors = $authorRepository->findBy(['nbBooks' => 0]);
        foreach ($emptyAuthors as $author) {
            $entityManager->remove($author);
        }
        $entityManager->flush();

        $this->addFlash('success', 'Auteurs vides supprimés !');

        return $this->redirectToRoute('author_index', [], Response::HTTP_SEE_OTHER);
    }
}