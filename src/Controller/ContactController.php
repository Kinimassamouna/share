<?php

namespace App\Controller;

use App\Entity\Contact;
use App\Entity\PartageFichier;
use App\Form\ContactType;
use App\Repository\ContactRepository;
use App\Repository\FichierRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ContactController extends AbstractController
{
    #[Route('/contacts', name: 'contacts_index')]
    public function index(ContactRepository $contactRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        return $this->render('base/contact.html.twig', [
            'contacts' => $contactRepository->findAll(),
        ]);
    }

    #[Route('/contacts/ajouter', name: 'contacts_ajouter')]
    public function ajouter(Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $contact = new Contact();
        $form = $this->createForm(ContactType::class, $contact);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $contact->setDateEnvoi(new \DateTime());
            $em->persist($contact);
            $em->flush();

            $this->addFlash('success', 'Contact ajouté avec succès');
            return $this->redirectToRoute('contacts_index');
        }

        return $this->render('contacts/ajouter.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/contacts/modifier/{id}', name: 'contacts_modifier')]
    public function modifier(Contact $contact, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $form = $this->createForm(ContactType::class, $contact);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Contact modifié avec succès');
            return $this->redirectToRoute('contacts_index');
        }

        return $this->render('contacts/modifier.html.twig', [
            'form' => $form->createView(),
            'contact' => $contact,
        ]);
    }

    #[Route('/contacts/supprimer/{id}', name: 'contacts_supprimer', methods: ['POST'])]
    public function supprimer(Contact $contact, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $em->remove($contact);
        $em->flush();

        $this->addFlash('success', 'Contact supprimé avec succès');
        return $this->redirectToRoute('contacts_index');
    }

    #[Route('/contacts/{id}/partager', name: 'contacts_partager', methods: ['GET','POST'])]
    public function partager(Contact $contact, Request $request, EntityManagerInterface $em, FichierRepository $fichierRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $mesFichiers = $fichierRepository->findBy(
            ['user' => $this->getUser()],
            ['dateEnvoi' => 'DESC']
        );

        if ($request->isMethod('POST')) {
            $fichierId = (int) $request->request->get('fichier_id', 0);
            $fichier = $fichierRepository->find($fichierId);

            if (!$fichier || $fichier->getUser() !== $this->getUser()) {
                throw $this->createAccessDeniedException();
            }

            $share = new PartageFichier();
            $share->setSender($this->getUser());
            $share->setFichier($fichier);
            $share->setReceiverEmail($contact->getEmail());
            $share->setCreatedAt(new \DateTimeImmutable());

            $em->persist($share);
            $em->flush();

            $this->addFlash('success', 'Fichier partagé avec ' . $contact->getEmail() . ' ✅');
            return $this->redirectToRoute('contacts_index');
        }

        return $this->render('contacts/partager.html.twig', [
            'contact' => $contact,
            'mesFichiers' => $mesFichiers,
        ]);
    }

    #[Route('/contacts/{id}/message', name: 'contacts_message', methods: ['GET'])]
    public function message(Contact $contact): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        // simple : ouvre le chat global avec préremplissage "@email"
        return $this->redirectToRoute('chat_index', [
            'to' => $contact->getEmail(),
        ]);
    }
}