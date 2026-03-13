<?php

 namespace App\Controller;

 use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
 use Symfony\Component\HttpFoundation\Response;
 use Symfony\Component\Routing\Attribute\Route;
 use App\Form\AjoutAmiType;
 use Doctrine\ORM\EntityManagerInterface;
 use Symfony\Component\HttpFoundation\Request;
 use App\Repository\UserRepository;
 class AmisController extends AbstractController
 {
    #[Route('/private-amis', name: 'app_amis')]
    public function amis(Request $request, EntityManagerInterface $em, UserRepository
 $userRepository): Response
    {
        if($request->get('id')!=null){
            $id = $request->get('id');
            $userDemande = $userRepository->find($id);
            if($userDemande){
                $this->getUser()->removeDemander($userDemande);
                $em->persist($this->getUser());
                $em->flush();
            }

        }

        if($request->get('idRefuser')!=null){
            $id = $request->get('idRefuser');
            $userRefuser = $userRepository->find($id);
            if($userRefuser){
                $this->getUser()->removeUsersDemande($userRefuser);
                $em->persist($this->getUser());
                $em->flush();
            }
        }

        if($request->get('idAccepter')!=null){
            $id = $request->get('idAccepter');
            $userAccepter = $userRepository->find($id);
           if($userAccepter){
                $this->getUser()->addAccepter($userAccepter);
                $userAccepter->addAccepter($this->getUser());
                $this->getUser()->removeUsersDemande($userAccepter);
                $em->persist($this->getUser());
                $em->persist($userAccepter);
                $em->flush();
            }
        }

        $form = $this->createForm(AjoutAmiType::class);

        if($request->isMethod('POST')){
            $form->handleRequest($request);
            if ($form->isSubmitted()&&$form->isValid()){
                $ami = $userRepository->findOneBy(array('email'=>$form->get('email')->getData()));
                if(!$ami){
                    $this->addFlash('notice','Ami introuvable');
                    return $this->redirectToRoute('app_amis');
                }
                else{
                    $this->getUser()->addDemander($ami);
                    $em->persist($this->getUser());
                    $em->flush();
                    $this->addFlash('notice','Invitation envoyée');
                    return $this->redirectToRoute('app_amis');
                }
               
            }

        // Supprimer un ami accepté
        if ($request->get('idSupprimer') != null) {
            $id = $request->get('idSupprimer');
            $ami = $userRepository->find($id);
            if ($ami) {
                $this->getUser()->removeAccepter($ami);  // méthode dans l'entité User
                $ami->removeAccepter($this->getUser());  // supprimer la relation inverse
                $em->persist($this->getUser());
                $em->persist($ami);
                $em->flush();
                $this->addFlash('notice', 'Ami supprimé avec succès.');
            }
        }

        }
        return $this->render('amis/amis.html.twig', [
            'form'=>$form
        ]);
    }

    #[Route('/private-amis/supprimer/{id}', name: 'app_supprimer_ami')]
    public function supprimerAmi(UserRepository $userRepository, EntityManagerInterface $em, int $id): Response
    {
        $ami = $userRepository->find($id);
        if ($ami) {
            $user = $this->getUser();
            $user->removeAccepter($ami);  // supprime l’ami de la liste
            $ami->removeAccepter($user);  // réciproque
            $em->persist($user);
            $em->persist($ami);
            $em->flush();
            $this->addFlash('notice', 'Ami supprimé avec succès !');
        } else {
            $this->addFlash('notice', 'Ami introuvable.');
        }
    
        return $this->redirectToRoute('app_amis');
    }

 }