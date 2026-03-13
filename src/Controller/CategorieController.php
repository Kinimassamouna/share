<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Form\CategorieType;
use App\Form\ModifierCategorieType;
use App\Form\SupprimerCategorieType;
use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CategorieController extends AbstractController
{
    #[Route('/categorie', name: 'app_ajout_categorie')]
    public function categorie(Request $request, EntityManagerInterface $em): Response
    {
        // Optionnel : si tu veux empêcher les visiteurs d’ajouter des catégories
        // $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $categorie = new Categorie();
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($categorie);
            $em->flush();

            $this->addFlash('success', 'Catégorie ajoutée avec succès !');
            return $this->redirectToRoute('app_ajout_categorie');
        }

        $categories = $em->getRepository(Categorie::class)->findBy([], ['libelle' => 'ASC']);

        return $this->render('categorie.html.twig', [
            'form' => $form->createView(),
            'categories' => $categories,
        ]);
    }

    #[Route('/api/categories', name: 'api_categories', methods: ['GET'])]
    public function apiCategories(CategorieRepository $repo): JsonResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $categories = $repo->findBy([], ['libelle' => 'ASC']);
        $data = array_map(fn($c) => [
            'id' => $c->getId(),
            'libelle' => $c->getLibelle(),
        ], $categories);

        return $this->json($data);
    }

    #[Route('/private-liste-categories', name: 'app_liste_categories', methods: ['GET', 'POST'])]
    public function listeCategories(Request $request, CategorieRepository $categorieRepository, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $categories = $categorieRepository->findAll();

        $form = $this->createForm(SupprimerCategorieType::class, null, [
            'categories' => $categories
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $selectedCategories = $form->get('categories')->getData();

            foreach ($selectedCategories as $categorie) {
                $em->remove($categorie);
            }

            $em->flush();
            $this->addFlash('notice', 'Catégories supprimées avec succès');

            return $this->redirectToRoute('app_liste_categories');
        }

        return $this->render('categorie/liste-categories.html.twig', [
            'categories' => $categories,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/private-modifier-categorie/{id}', name: 'app_modifier_categorie')]
    public function modifierCategorie(Request $request, Categorie $categorie, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $form = $this->createForm(ModifierCategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('notice', 'Catégorie modifiée');
            return $this->redirectToRoute('app_liste_categories');
        }

        return $this->render('categorie/modifier-categorie.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/private-supprimer-categorie/{id}', name: 'app_supprimer_categorie', methods: ['POST'])]
    public function supprimerCategorie(Categorie $categorie, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $em->remove($categorie);
        $em->flush();

        $this->addFlash('notice', 'Catégorie supprimée');
        return $this->redirectToRoute('app_liste_categories');
    }
}