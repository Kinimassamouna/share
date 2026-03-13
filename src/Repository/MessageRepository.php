<?php

namespace App\Repository;

use App\Entity\Message;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Message>
 */
class MessageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Message::class);
    }

    /**
     * Retourne les derniers messages (ex: pour /api/messages/derniers).
     */
    public function findLastMessages(int $limit = 10): array
    {
        return $this->createQueryBuilder('m')
            ->leftJoin('m.author', 'a')->addSelect('a')
            ->orderBy('m.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne tous les messages triés par date croissante (chat global).
     */
    public function findAllOrderedAsc(): array
    {
        return $this->createQueryBuilder('m')
            ->leftJoin('m.author', 'a')->addSelect('a')
            ->orderBy('m.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * ✅ Filtre E6 : par auteur (authorId) + tri ASC
     * Si $authorId est null => renvoie tous les messages.
     */
    public function findFiltered(?int $authorId = null): array
    {
        $qb = $this->createQueryBuilder('m')
            ->leftJoin('m.author', 'a')->addSelect('a')
            ->orderBy('m.createdAt', 'ASC');

        if ($authorId !== null) {
            $qb->andWhere('a.id = :aid')
               ->setParameter('aid', $authorId);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * ✅ E6 : Jointure + Group By + Having
     * Retourne les auteurs ayant envoyé au moins $minMessages messages.
     *
     * Résultat: ['authorId' => ..., 'email' => ..., 'messageCount' => ...]
     */
    public function findAuthorsWithAtLeastNMessages(int $minMessages = 1): array
    {
        return $this->createQueryBuilder('m')
            ->innerJoin('m.author', 'a')
            ->select('a.id AS authorId, a.email AS email, COUNT(m.id) AS messageCount')
            ->groupBy('a.id')
            ->having('COUNT(m.id) >= :min')
            ->setParameter('min', $minMessages)
            ->orderBy('messageCount', 'DESC')
            ->getQuery()
            ->getArrayResult();
    }
}