# Formulaire d'Action Réalisée - Documentation

## Résumé des modifications

Le formulaire d'action réalisée a été complètement refondu pour correspondre aux spécifications demandées.

## Champs du formulaire

| Champ | Type | Description | Obligatoire |
|-------|------|-------------|-------------|
| **Titre de l'action** | Texte | Ex: "Partenariat avec la Fondation ISPRIC – Opération Ramadan 2024" | Oui |
| **Date de début** | Date | Ex: 2024-03-10 | Oui |
| **Date de fin** | Date | Ex: 2024-04-08 | Non |
| **Lieu** | Texte | Ex: "Faladié, Bamako" | Oui |
| **Contexte** | Zone de texte | Brève explication du pourquoi de l'action | Oui |
| **Objectif** | Zone de texte | Ce que l'action cherche à atteindre | Oui |
| **Activités / Dons effectués** | Zone de texte | Détails concrets (quantités, montants, types de dons, etc.) | Oui |
| **Montant total dépensé** | Numérique | Ex: 65000 (en FCFA) | Non |
| **Partenaires impliqués** | Texte | Ex: "Fondation ISPRIC" | Non |
| **Message / Impact / Bilan** | Zone de texte | Message solidaire ou conclusion | Non |
| **Projet associé** | Liste déroulante | Pour rattacher l'action à un projet | Non |
| **Médias** | Upload (image) | Pour ajouter des photos de l'action | Non |
| **Statut** | Choix | Valeurs: Réalisée / En cours / Planifiée | Oui |
| **Témoignages** | Zone de texte | Témoignages optionnels | Non |

## Fichiers modifiés

### 1. Entité (`src/Entity/ActionRealisee.php`)
- ✅ Ajout de tous les nouveaux champs
- ✅ Ajout des constantes pour les statuts
- ✅ Ajout des getters et setters
- ✅ Ajout de méthodes utilitaires (`getLibelleStatut()`, `estTerminee()`, etc.)
- ✅ Relation avec l'entité `Projet`

### 2. Formulaire (`src/Form/ActionRealiseeType.php`)
- ✅ Configuration de tous les champs avec les bons types
- ✅ Ajout de placeholders et d'attributs HTML
- ✅ Configuration de l'upload de fichiers (images uniquement, max 5MB)
- ✅ Intégration avec l'entité `Projet`

### 3. Contrôleur (`src/Controller/ActionRealiseeController.php`)
- ✅ Mise à jour du tri par `dateDebut` au lieu de `date`
- ✅ Gestion de l'upload des photos (existante, conservée)

### 4. Templates Twig

#### `templates/actionrealisee/new.html.twig`
- ✅ Formulaire de création avec support multipart/form-data

#### `templates/actionrealisee/edit.html.twig`
- ✅ Formulaire d'édition avec support multipart/form-data

#### `templates/actionrealisee/show.html.twig`
- ✅ Affichage complet de tous les champs
- ✅ Badge de statut coloré
- ✅ Affichage conditionnel des champs optionnels
- ✅ Galerie de photos
- ✅ Formatage du montant en FCFA

#### `templates/actionrealisee/index.html.twig`
- ✅ Liste des actions avec les nouveaux champs
- ✅ Badge de statut
- ✅ Affichage de la période (date début - date fin)
- ✅ Localisation avec icône

### 5. Base de données
- ✅ Migration créée (`migrations/Version20251007110930.php`)
- ✅ Migration exécutée avec succès

## Statuts disponibles

- **Réalisée** (`realisee`) - Badge vert
- **En cours** (`en_cours`) - Badge orange/warning
- **Planifiée** (`planifiee`) - Badge bleu/info

## Utilisation

### Créer une nouvelle action
1. Accéder à `/actions-realisees/ajouter` (nécessite ROLE_ADMIN)
2. Remplir le formulaire
3. Uploader des photos (optionnel)
4. Enregistrer

### Modifier une action
1. Accéder à `/actions-realisees/{id}/modifier` (nécessite ROLE_ADMIN)
2. Modifier les champs souhaités
3. Ajouter de nouvelles photos (les anciennes sont conservées)
4. Mettre à jour

### Afficher les actions
- Liste: `/actions-realisees`
- Détail: `/actions-realisees/{id}`

## Notes techniques

- Les photos sont stockées dans `public/uploads/images/`
- Format accepté: JPG, PNG, WEBP
- Taille maximale: 5MB par image
- La devise utilisée est le Franc CFA (XOF)
- Les champs texte longs supportent le formatage avec `nl2br` (sauts de ligne)

## Prochaines étapes possibles

- Ajouter une validation de la date de fin (doit être après la date de début)
- Implémenter un système de galerie avec lightbox pour les photos
- Ajouter des filtres sur la page index (par statut, par projet, par date)
- Exporter les actions en PDF
- Ajouter des statistiques (montant total dépensé, nombre d'actions par statut, etc.)
