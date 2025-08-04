<?php

namespace App\Service;

use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Core\Security;

class RoleService
{
    private $entityManager;
    private $security;

    public function __construct(EntityManagerInterface $entityManager, Security $security)
    {
        $this->entityManager = $entityManager;
        $this->security = $security;
    }

    public function changeRole(Utilisateur $user, string $newRole): void
    {
        if (!$this->security->isGranted('ROLE_ADMIN')) {
            throw new \Exception('Seul un administrateur peut changer les rôles.');
        }

        // Vérifier que le rôle est valide
        $validRoles = [
            Utilisateur::ROLE_DONATEUR,
            Utilisateur::ROLE_BENVOLE,
            Utilisateur::ROLE_PARTENAIRE,
            Utilisateur::ROLE_ADMIN
        ];

        if (!in_array($newRole, $validRoles)) {
            throw new \Exception('Rôle invalide.');
        }

        // Ne pas permettre à un admin de se retirer les droits admin
        if ($user->getId() === $this->security->getUser()->getId() && $newRole !== Utilisateur::ROLE_ADMIN) {
            throw new \Exception('Vous ne pouvez pas vous retirer les droits administrateur.');
        }

        // Changer le rôle
        $user->setRoles([$newRole]);
        $this->entityManager->flush();
    }

    public function hasRole(Utilisateur $user, string $role): bool
    {
        return in_array($role, $user->getRoles());
    }

    public function getAvailableRoles(): array
    {
        return [
            Utilisateur::ROLE_DONATEUR => 'Donateur',
            Utilisateur::ROLE_BENVOLE => 'Bénévole',
            Utilisateur::ROLE_PARTENAIRE => 'Partenaire',
            Utilisateur::ROLE_ADMIN => 'Administrateur'
        ];
    }
}
