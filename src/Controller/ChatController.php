<?php

namespace App\Controller;

use App\Entity\Message;
use App\Repository\MessageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;

class ChatController extends AbstractController
{
    #[Route('/chat', name: 'chat_index')]
    public function index(Request $request)
    {
        return $this->render('chat/index.html.twig', [
            'toEmail' => $request->query->get('to'),
        ]);
    }

    #[Route('/api/messages', name: 'chat_get_messages', methods: ['GET'])]
    public function getMessages(MessageRepository $repo, Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $authorId = $request->query->getInt('authorId', 0) ?: null;
        $messages = $repo->findFiltered($authorId);

        $data = [];
        foreach ($messages as $msg) {
            $data[] = [
                'id' => $msg->getId(),
                'content' => $msg->getContent(),
                'author' => $msg->getAuthor() ? $msg->getAuthor()->getEmail() : 'Anonyme',
                'authorId' => $msg->getAuthor() ? $msg->getAuthor()->getId() : null,
                'createdAt' => $msg->getCreatedAt()->format('c'),
            ];
        }

        return $this->json($data);
    }

    #[Route('/api/messages', name: 'chat_send_message', methods: ['POST'])]
    public function sendMessage(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $data = json_decode($request->getContent(), true) ?? [];
        $texte = trim($data['texte'] ?? '');

        if ($texte === '' || mb_strlen($texte) > 500) {
            return $this->json(['error' => 'Message invalide'], 400);
        }

        $message = new Message();
        $message->setContent($texte);
        $message->setAuthor($this->getUser());
        $message->setCreatedAt(new \DateTime());

        $em->persist($message);
        $em->flush();

        return $this->json([
            'success' => true,
            'message' => [
                'id' => $message->getId(),
                'content' => $message->getContent(),
                'author' => $message->getAuthor() ? $message->getAuthor()->getEmail() : 'Anonyme',
                'authorId' => $message->getAuthor() ? $message->getAuthor()->getId() : null,
                'createdAt' => $message->getCreatedAt()->format('c'),
            ],
        ]);
    }

    #[Route('/api/messages/derniers', name: 'chat_recent_messages', methods: ['GET'])]
    public function getRecentMessages(MessageRepository $repo): JsonResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $messages = $repo->findLastMessages(10);

        $data = [];
        foreach ($messages as $msg) {
            $data[] = [
                'id' => $msg->getId(),
                'content' => $msg->getContent(),
                'author' => $msg->getAuthor() ? $msg->getAuthor()->getEmail() : 'Anonyme',
                'authorId' => $msg->getAuthor() ? $msg->getAuthor()->getId() : null,
                'createdAt' => $msg->getCreatedAt()->format('c'),
            ];
        }

        return $this->json($data);
    }

    #[Route('/api/messages/{id}', name: 'chat_patch_message', methods: ['PATCH'])]
    public function patchMessage(int $id, Request $request, EntityManagerInterface $em, MessageRepository $repo): JsonResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $message = $repo->find($id);
        if (!$message) {
            throw new NotFoundHttpException('Message introuvable');
        }

        $user = $this->getUser();
        $isOwner = $message->getAuthor() && $user && $message->getAuthor()->getId() === $user->getId();

        if (!$isOwner && !$this->isGranted('ROLE_MOD') && !$this->isGranted('ROLE_ADMIN')) {
            return $this->json(['error' => 'Accès refusé'], 403);
        }

        $data = json_decode($request->getContent(), true) ?? [];
        $texte = trim($data['texte'] ?? '');

        if ($texte === '' || mb_strlen($texte) > 500) {
            return $this->json(['error' => 'Message invalide'], 400);
        }

        $message->setContent($texte);
        $em->flush();

        return $this->json([
            'success' => true,
            'message' => [
                'id' => $message->getId(),
                'content' => $message->getContent(),
                'authorId' => $message->getAuthor() ? $message->getAuthor()->getId() : null,
                'createdAt' => $message->getCreatedAt()->format('c'),
            ],
        ]);
    }

    #[Route('/api/messages/stats', name: 'chat_messages_stats', methods: ['GET'])]
    public function statsMessages(MessageRepository $repo, Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $min = (int) $request->query->get('min', 2);
        if ($min < 1) {
            $min = 1;
        }

        $stats = $repo->findAuthorsWithAtLeastNMessages($min);

        return $this->json($stats);
    }
}