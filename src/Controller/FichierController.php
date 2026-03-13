<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Form\FichierType;
use App\Entity\Fichier;
use App\Repository\UserRepository;
use App\Repository\ScategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\String\Slugger\SluggerInterface;

class FichierController extends AbstractController
{
    
    #[Route('/ajout-fichier', name: 'app_ajout_fichier')]
public function ajoutFichier(Request $request, ScategorieRepository $scategorieRepository, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
{
    $fichier = new Fichier();
    $scategories = $scategorieRepository->findBy([], ['categorie'=>'asc', 'numero'=>'asc']);

    $form = $this->createForm(FichierType::class, $fichier, ['scategories' => $scategories]);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        // Ajouter les sous-catégories
        $selectedScategories = $form->get('scategories')->getData();
        foreach ($selectedScategories as $scategorie) {
            $fichier->addScategory($scategorie);
        }

        // Gestion de l'upload
        $file = $form->get('fichier')->getData();
        if ($file) {
            // ✅ Vérification de la taille 
           //if ($file->getSize() > 2 * 1024 * 1024) {
           //    $this->addFlash('notice', 'Le fichier ne doit pas dépasser 2 Mo.');
           //   return $this->redirectToRoute('app_ajout_fichier');
           // }
            $nomFichierServeur = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $nomFichierServeur = $slugger->slug($nomFichierServeur);
            $nomFichierServeur = $nomFichierServeur.'-'.uniqid().'.'.$file->guessExtension();

            try {
                $fichier->setNomServeur($nomFichierServeur);
                $fichier->setNomOriginal($file->getClientOriginalName());
                $fichier->setDateEnvoi(new \DateTime());
                $fichier->setExtension($file->guessExtension());
                $fichier->setTaille($file->getSize());
                $fichier->setUser($this->getUser());

                $entityManager->persist($fichier);
                $entityManager->flush();

                $file->move($this->getParameter('file_directory'), $nomFichierServeur);
                $this->addFlash('notice', 'Fichier envoyé');

                return $this->redirectToRoute('app_ajout_fichier');
            } catch (\Exception $e) {
                $this->addFlash('notice', 'Erreur d\'envoi');
            }
        } else {
            // Aucun fichier uploadé mais formulaire valide
            $fichier->setUser($this->getUser());
            $entityManager->persist($fichier);
            $entityManager->flush();

            $this->addFlash('success', 'Fichier ajouté avec succès !');
            return $this->redirectToRoute('app_ajout_fichier');
        }
    }

    return $this->render('fichier/ajout-fichier.html.twig', [
        'form' => $form,
        'scategories' => $scategories
    ]);
}


    #[Route('/liste-fichiers-par-utilisateur', name: 'app_liste_fichiers_par_utilisateur')]
    public function listeFichiersParUtilisateur(UserRepository $userRepository): Response
    {
        $users = $userRepository->findBy([], ['nom'=>'asc', 'prenom'=>'asc']);
        return $this->render('fichier/liste-fichiers-par-utilisateur.html.twig', ['users'=>$users]);
    }


    #[Route('/private-telechargement-fichier/{id}', name: 'app_telechargement_fichier', requirements:
    ["id"=>"\d+"] )]
       public function telechargementFichier(Fichier $fichier) {
           if ($fichier == null){
               $this->redirectToRoute('app_liste_fichiers_par_utilisateur'); }
           else{
    return $this->file($this->getParameter('file_directory').'/'.$fichier->getNomServeur(),
    $fichier->getNomOriginal());
           } 
       }

}
