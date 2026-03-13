<?php

namespace App\Controller;

use App\Entity\Fichier;
use App\Form\FichierUserType;
use App\Repository\FichierRepository;
use App\Repository\ScategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

class ProfilController extends AbstractController
{
    
#[Route('/profil', name: 'app_profil')]
public function profil(Request $request, FichierRepository $fichierRepository, EntityManagerInterface $entityManager, SluggerInterface $slugger, ScategorieRepository $scategorieRepository): Response
{
    $user = $this->getUser();
    if (!$user) {
        return $this->redirectToRoute('app_login');
    }

    $fichiers = $fichierRepository->findBy(['user' => $user], ['dateEnvoi' => 'DESC']);
    $scategories = $scategorieRepository->findBy([], ['categorie' => 'asc', 'numero' => 'asc']);

    // Formulaire pour uploader un fichier
    $fichier = new Fichier();
    $form = $this->createForm(FichierUserType::class, $fichier, ['scategories' => $scategories]);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $fichier->setUser($user); // on assigne l'utilisateur connecté

        $file = $form->get('fichier')->getData();
        if ($file) {
            $nomFichierServeur = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $nomFichierServeur = $slugger->slug($nomFichierServeur);
            $nomFichierServeur = $nomFichierServeur.'-'.uniqid().'.'.$file->guessExtension();

            try {
                $fichier->setNomServeur($nomFichierServeur);
                $fichier->setNomOriginal($file->getClientOriginalName());
                $fichier->setDateEnvoi(new \DateTime());
                $fichier->setExtension($file->guessExtension());
                $fichier->setTaille($file->getSize());

                $entityManager->persist($fichier);
                $entityManager->flush();

                $file->move($this->getParameter('file_directory'), $nomFichierServeur);
                $this->addFlash('success', 'Fichier envoyé avec succès !');

                return $this->redirectToRoute('app_profil');
            } catch (FileException $e) {
                $this->addFlash('danger', 'Erreur lors de l\'envoi du fichier.');
            }
        }
    }

    return $this->render('profil/profil.html.twig', [
        'user' => $user,
        'fichiers' => $fichiers,
        'form' => $form->createView(),
    ]);
}
}