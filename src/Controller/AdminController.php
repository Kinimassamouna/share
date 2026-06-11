<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\StatutUtilisateur;
use App\Repository\UserRepository;
use App\Repository\StatutUtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'app_admin')]
    public function index(): Response
    {
        return $this->render('admin/index.html.twig', [
            'controller_name' => 'AdminController',
        ]);
    }

    #[Route('/admin/utilisateurs', name: 'admin_utilisateurs')]
    public function utilisateurs(UserRepository $userRepository): Response
    {
        $users = $userRepository->findAll();
        return $this->render('admin/utilisateurs.html.twig', [
            'users' => $users
        ]);
    }

    #[Route('/admin/utilisateur/{id}/historique', name: 'admin_historique_statuts')]
    public function historiqueStatuts(
        User $user,
        StatutUtilisateurRepository $statutRepo
    ): Response
    {
        $historique = $statutRepo->findBy(
            ['utilisateur' => $user],
            ['dateChangement' => 'DESC']
        );
        return $this->render('admin/historique_statuts.html.twig', [
            'user' => $user,
            'historique' => $historique
        ]);
    }

    #[Route('/admin/utilisateur/{id}/statut', name: 'admin_changer_statut', methods: ['POST'])]
    public function changerStatut(
        User $user,
        Request $request,
        EntityManagerInterface $em
    ): Response
    {  
        $nouveauStatut = $request->request->get('statut');

        $statut = new StatutUtilisateur();
        $statut->setUtilisateur($user);
        $statut->setStatut($nouveauStatut);
        $statut->setDateChangement(new \DateTime());

        $user->setStatutActuel($nouveauStatut);

        $em->persist($statut);
        $em->flush();

        return $this->redirectToRoute('admin_utilisateurs');
    }  

    #[Route('/admin/utilisateur/{id}/statut/form', name: 'admin_changer_statut_form', methods: ['GET'])]
    public function changerStatutForm(User $user): Response
    {
        return $this->render('admin/changer_statut.html.twig', [
            'user' => $user
        ]);
    }
} 