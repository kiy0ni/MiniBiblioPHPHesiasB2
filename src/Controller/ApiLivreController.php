<?php

namespace App\Controller;

use App\Entity\Livre;
use App\Form\LivreType;
use App\Repository\LivreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/livres', format: 'json')]
final class ApiLivreController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function list(LivreRepository $repository): JsonResponse
    {
        $livres = $repository->findAll();

        $data = [];
        foreach ($livres as $livre) {
            $data[] = $this->transformToArray($livre);
        }

        return $this->json($data);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function getDetails(LivreRepository $repository, int $id): JsonResponse
    {
        $livre = $repository->find($id);

        if (!$livre) {
            return $this->json(['erreur' => 'Le livre n\'existe pas'], 404);
        }

        $data = $this->transformToArray($livre);
        return $this->json($data, 200);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $livre = new Livre();
        $form = $this->createForm(LivreType::class, $livre, ['csrf_protection' => false]);
        $form->submit($request->toArray());

        if (!$form->isValid()) {
            return $this->json(['erreur' => 'Données pas valide'], 400);
        }

        $entityManager->persist($livre);
        $entityManager->flush();

        $data = $this->transformToArray($livre);
        return $this->json($data, 201);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(LivreRepository $repository, int $id, Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $livre = $repository->find($id);

        if (!$livre) {
            return $this->json(['erreur' => 'Le livre n\'existe pas'], 404);
        }

        $form = $this->createForm(LivreType::class, $livre, ['csrf_protection' => false]);
        $form->submit($request->toArray());

        if (!$form->isValid()) {
            return $this->json(['erreur' => 'Données pas valide'], 400);
        }

        $entityManager->persist($livre);
        $entityManager->flush();

        $data = $this->transformToArray($livre);
        return $this->json($data, 200);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(LivreRepository $repository, int $id, EntityManagerInterface $entityManager): JsonResponse
    {
        $livre = $repository->find($id);

        if (!$livre) {
            return $this->json(['erreur' => 'Le livre n\'existe pas'], 404);
        }

        $entityManager->remove($livre);
        $entityManager->flush();

        return $this->json(['message' => 'Le livre a été supprimé'], 204);
    }

    private function transformToArray(Livre $livre): array
    {
        return [
            'id' => $livre->getId(),
            'titre' => $livre->getTitre(),
            'auteur' => $livre->getAuteur(),
            'annee' => $livre->getAnnee(),
            'resume' => $livre->getResume(),
            'categorie' => $livre->getCategorie()->getNom(),
        ];
    }
}
