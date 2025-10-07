<?php

require_once __DIR__.'/../config/bootstrap.php';

use App\Entity\Projet;
use Symfony\Component\Filesystem\Filesystem;

$entityManager = require __DIR__.'/../config/doctrine.php';
$filesystem = new Filesystem();
$projectDir = __DIR__.'/../public/uploads/projets/';

// Récupérer tous les projets
$projets = $entityManager->getRepository(Projet::class)->findAll();

foreach ($projets as $projet) {
    // Créer un nom de fichier propre à partir du nom du projet
    $cleanName = strtolower($projet->getNom());
    $cleanName = str_replace(['é', 'è', 'ê', 'ë', 'à', 'â', 'ä', 'ô', 'ö', 'ù', 'û', 'ü', 'ÿ', 'ç', ' '], 
                            ['e', 'e', 'e', 'e', 'a', 'a', 'a', 'o', 'o', 'u', 'u', 'u', 'y', 'c', '-'], 
                            $cleanName);
    $newFilename = $cleanName . '.jpg';
    $newPath = $projectDir . $newFilename;
    
    // Si le fichier existe déjà avec le nouveau nom, passer au projet suivant
    if ($filesystem->exists($newPath)) {
        echo "Le fichier $newFilename existe déjà.\n";
        continue;
    }
    
    // Essayer de trouver une image existante pour ce projet (par exemple, avec l'ID du projet dans le nom)
    $existingFiles = glob($projectDir . '*' . $projet->getId() . '*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
    
    if (!empty($existingFiles)) {
        // Prendre le premier fichier trouvé
        $oldPath = $existingFiles[0];
        $extension = pathinfo($oldPath, PATHINFO_EXTENSION);
        $newPath = $projectDir . $cleanName . '.' . $extension;
        
        // Renommer le fichier
        try {
            $filesystem->rename($oldPath, $newPath);
            echo "Renommé : " . basename($oldPath) . " -> " . basename($newPath) . "\n";
        } catch (\Exception $e) {
            echo "Erreur lors du renommage de " . basename($oldPath) . ": " . $e->getMessage() . "\n";
        }
    } else {
        echo "Aucune image trouvée pour le projet : " . $projet->getNom() . " (ID: " . $projet->getId() . ")\n";
    }
}

echo "\nTraitement terminé.\n";
