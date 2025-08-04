<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class BaseFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Cette fixture de base ne fait rien, elle sert uniquement comme dépendance
    }
}
