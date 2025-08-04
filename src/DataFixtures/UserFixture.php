<?php

namespace App\DataFixtures;

use App\Entity\Utilisateur;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixture extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $email = 'diawarakha19@gmail.com';
        $password = 'Khady2019';

        $repo = $manager->getRepository(\App\Entity\Utilisateur::class);
        $admin = $repo->findOneBy(['email' => $email]);

        if (!$admin) {
            $admin = new Utilisateur();
            $admin->setEmail($email);
            $admin->setNom('Diawara');
            $admin->setPrenom('Khady');
            $admin->setAdresse('Mali');
            $admin->setRoles(['ROLE_ADMIN']);
        }
        $admin->setPassword($this->passwordHasher->hashPassword($admin, $password));
        $manager->persist($admin);
        $manager->flush();
    }
}
