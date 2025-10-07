<?php

// Dossier source des images
$sourceDir = __DIR__ . '/../public/uploads/projets/';

// Fonction pour nettoyer le nom du fichier
function cleanFilename($string) {
    $string = strtolower($string);
    $string = str_replace(
        ['é', 'è', 'ê', 'ë', 'à', 'â', 'ä', 'ô', 'ö', 'ù', 'û', 'ü', 'ÿ', 'ç', ' '],
        ['e', 'e', 'e', 'e', 'a', 'a', 'a', 'o', 'o', 'u', 'u', 'u', 'y', 'c', '-'],
        $string
    );
    $string = preg_replace('/[^a-z0-9-]/', '', $string);
    return preg_replace('/-+/', '-', $string);
}

// Liste des projets avec leurs IDs et noms
$projets = [
    1 => "Soutien Humanitaire à Faladié",
    2 => "Bien-Être et Protection des Nourrissons à Bamako",
    3 => "Bien-Être et Protection des Nourrissons à Bamako"
];

// Parcourir les fichiers du dossier
$files = glob($sourceDir . '*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);

foreach ($files as $file) {
    $filename = basename($file);
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    // Vérifier si le fichier contient un ID de projet
    foreach ($projets as $id => $nom) {
        if (strpos($filename, (string)$id) !== false) {
            $newName = cleanFilename($nom) . '.' . $extension;
            $newPath = $sourceDir . $newName;
            
            // Vérifier si le fichier de destination existe déjà
            if (file_exists($newPath) && $newPath !== $file) {
                echo "Le fichier $newName existe déjà. Suppression de $filename.\n";
                unlink($file);
            } else {
                rename($file, $newPath);
                echo "Renommé : $filename -> $newName\n";
            }
            continue 2; // Passer au fichier suivant
        }
    }
    
    // Si le fichier ne contient pas d'ID de projet, essayer de le matcher par nom
    foreach ($projets as $id => $nom) {
        $cleanProjetName = cleanFilename($nom);
        if (strpos(cleanFilename($filename), $cleanProjetName) !== false) {
            $newName = $cleanProjetName . '.' . $extension;
            $newPath = $sourceDir . $newName;
            
            if (file_exists($newPath) && $newPath !== $file) {
                echo "Le fichier $newName existe déjà. Suppression de $filename.\n";
                unlink($file);
            } else {
                rename($file, $newPath);
                echo "Renommé par correspondance de nom : $filename -> $newName\n";
            }
            continue 2; // Passer au fichier suivant
        }
    }
    
    echo "Aucune correspondance trouvée pour : $filename\n";
}

echo "\nTraitement terminé.\n";
