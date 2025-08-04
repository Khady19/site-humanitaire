<?php

namespace App\DataFixtures;

use App\Entity\Projet;
use App\Entity\CategorieProjet;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ProjetFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Création des catégories de projets
        $categories = [
            'Education' => 'Projets éducatifs et formation',
            'Sante' => 'Projets de santé et bien-être',
            'Environnement' => 'Projets environnementaux',
            'Developpement' => 'Projets de développement communautaire',
            'Urgence' => 'Projets d\'urgence humanitaire'
        ];

        $categorieEntities = [];
        foreach ($categories as $nom => $description) {
            $categorie = new CategorieProjet();
            $categorie->setNom($nom);
            $manager->persist($categorie);
            $categorieEntities[$nom] = $categorie;
        }

        // Création des projets
        $projets = [
            [
                'nom' => 'Construction d\'une école primaire',
                'description' => 'Construction d\'une école primaire de 6 classes dans le village de Koulikoro pour permettre l\'accès à l\'éducation à 150 enfants.',
                'localisation' => 'Koulikoro, Mali',
                'beneficiaires' => '150 enfants',
                'statut' => 'En cours',
                'dateDebut' => '2024-01-15',
                'dateFin' => '2024-12-31',
                'categorie' => 'Education'
            ],
            [
                'nom' => 'Centre de santé communautaire',
                'description' => 'Mise en place d\'un centre de santé communautaire avec dispensaire et maternité pour améliorer l\'accès aux soins de base.',
                'localisation' => 'Sikasso, Mali',
                'beneficiaires' => '5000 personnes',
                'statut' => 'Planifié',
                'dateDebut' => '2024-03-01',
                'dateFin' => '2025-02-28',
                'categorie' => 'Sante'
            ],
            [
                'nom' => 'Programme de reboisement',
                'description' => 'Plantation de 10 000 arbres fruitiers et forestiers pour lutter contre la désertification et améliorer la biodiversité.',
                'localisation' => 'Mopti, Mali',
                'beneficiaires' => '2000 agriculteurs',
                'statut' => 'Terminé',
                'dateDebut' => '2023-06-01',
                'dateFin' => '2023-12-31',
                'categorie' => 'Environnement'
            ],
            [
                'nom' => 'Formation en artisanat local',
                'description' => 'Formation de 50 artisans locaux aux techniques modernes de production et de commercialisation pour améliorer leurs revenus.',
                'localisation' => 'Tombouctou, Mali',
                'beneficiaires' => '50 artisans',
                'statut' => 'En cours',
                'dateDebut' => '2024-02-01',
                'dateFin' => '2024-08-31',
                'categorie' => 'Developpement'
            ],
            [
                'nom' => 'Aide d\'urgence - Inondations',
                'description' => 'Distribution de kits d\'urgence (nourriture, eau, abris) aux populations touchées par les inondations saisonnières.',
                'localisation' => 'Gao, Mali',
                'beneficiaires' => '3000 personnes',
                'statut' => 'En cours',
                'dateDebut' => '2024-07-01',
                'dateFin' => '2024-09-30',
                'categorie' => 'Urgence'
            ]
        ];

        foreach ($projets as $projetData) {
            $projet = new Projet();
            $projet->setNom($projetData['nom']);
            $projet->setDescription($projetData['description']);
            $projet->setLocalisation($projetData['localisation']);
            $projet->setBeneficiaires($projetData['beneficiaires']);
            $projet->setStatut($projetData['statut']);
            $projet->setDateDebut(new \DateTime($projetData['dateDebut']));
            $projet->setDateFin(new \DateTime($projetData['dateFin']));
            $projet->setCategorie($categorieEntities[$projetData['categorie']]);

            $manager->persist($projet);
        }

        $manager->flush();
    }
} 