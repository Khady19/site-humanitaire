<?php

namespace App\DataFixtures;

use App\Entity\TypeDon;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class TypeDonFixture extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // Types de dons
        $types = [
            'Matériel' => 'Don de matériel',
            'Monétaire' => 'Don monétaire',
            'Autre' => 'Autre type de don'
        ];

        foreach ($types as $code => $libelle) {
            $typeDon = new TypeDon();
            $typeDon->setLibelle($libelle);
            
            $manager->persist($typeDon);
            $this->addReference('type_don_' . strtolower($code), $typeDon);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            'App\DataFixtures\BaseFixture'
        ];
    }
}
