<?php

namespace App\Controller;

use App\Entity\SousCategorie;
use App\Form\SousCategorieType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class SousCategorieController extends AbstractController
{
    #[Route('/sous-categorie/modifier/{id}', name: 'app_souscategorie_modifier')]
    public function modifierSousCategorie(Request $request, SousCategorie $sousCategorie, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $form = $this->createForm(SousCategorieType::class, $sousCategorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Sous-catégorie modifiée avec succès !');

            return $this->redirectToRoute('app_souscategorie_liste');
        }

        return $this->render('souscategorie/modifier.html.twig', [
            'sousCategorieForm' => $form->createView(),
        ]);
    }

    #[Route('/sous-categorie/supprimer/{id}', name: 'app_souscategorie_supprimer', methods: ['POST'])]
    public function supprimerSousCategorie(Request $request, SousCategorie $sousCategorie, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if ($this->isCsrfTokenValid('supprimer'.$sousCategorie->getId(), $request->request->get('_token'))) {
            $entityManager->remove($sousCategorie);
            $entityManager->flush();
            $this->addFlash('success', 'Sous-catégorie supprimée avec succès !');
        }

        return $this->redirectToRoute('app_souscategorie_liste');
    }
}
