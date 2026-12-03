<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Livre;
use App\Form\LivreType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

final class LivreController extends AbstractController
{
    #[Route('/', name: 'app_livre')]
    public function index(EntityManagerInterface $entityManager): Response
    {

        $livres = $entityManager->getRepository(Livre::class)->findAll();

        return $this->render('livre/index.html.twig', [
            'controller_name' => 'LivreController',
            'livres' => $livres
        ]);
    }

    #[Route('/livre/details/{id}', name: 'app_livre_details')]
    public function details(EntityManagerInterface $entityManager, Livre $livre): Response
    {

        $livre = $entityManager->getRepository(Livre::class)->find($livre->getId());

        return $this->render('livre/details.html.twig', [
            'controller_name' => 'LivreController',
            'livre' => $livre
        ]);
    }

    #[Route('/livre/new', name: 'app_livre_new')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $livre = new Livre();

        $form = $this->createForm(LivreType::class, $livre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($livre);
            $entityManager->flush();

            return $this->redirectToRoute('app_livre');
        }

        return $this->render('livre/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/livre/modify/{id}', name: 'app_livre_modify')]
    public function modify(Request $request, EntityManagerInterface $entityManager, Livre $livre): Response
    {
        $form = $this->createForm(LivreType::class, $livre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($livre);
            $entityManager->flush();

            return $this->redirectToRoute('app_livre_details', ['id' => $livre->getId()]);
        }

        return $this->render('livre/modify.html.twig', [
            'form' => $form,
            'livre' => $livre
        ]);
    }

    #[Route('/livre/delete/{id}', name: 'app_livre_delete')]
    public function delete(EntityManagerInterface $entityManager, Livre $livre): Response
    {
        $entityManager->remove($livre);
        $entityManager->flush();

        return $this->redirectToRoute('app_livre');
    }
}
