<?php

namespace App\Service;

use App\Entity\Notification;
use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;

class NotificationService
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function createNotification(string $message, Utilisateur $utilisateur): Notification
    {
        $notification = new Notification();
        $notification->setMessage($message);
        $notification->setUtilisateur($utilisateur);
        
        $this->entityManager->persist($notification);
        $this->entityManager->flush();
        
        return $notification;
    }

    public function markAsRead(Notification $notification): void
    {
        $notification->setLu(true);
        $this->entityManager->flush();
    }

    public function deleteNotification(Notification $notification): void
    {
        $this->entityManager->remove($notification);
        $this->entityManager->flush();
    }

    public function getUnreadNotifications(Utilisateur $utilisateur): array
    {
        return $this->entityManager
            ->getRepository(Notification::class)
            ->findBy([
                'utilisateur' => $utilisateur,
                'lu' => false
            ]);
    }
}
