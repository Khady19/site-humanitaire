<?php

namespace App\Entity;

use App\Repository\ActionRealiseeRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ActionRealiseeRepository::class)]
class ActionRealisee
{
    const STATUT_REALISEE = 'realisee';
    const STATUT_EN_COURS = 'en_cours';
    const STATUT_PLANIFIEE = 'planifiee';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le titre est obligatoire")]
    private ?string $titre = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotBlank(message: "La date de début est obligatoire")]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le lieu est obligatoire")]
    private ?string $lieu = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: "Le contexte est obligatoire")]
    private ?string $contexte = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: "L'objectif est obligatoire")]
    private ?string $objectif = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: "Les activités sont obligatoires")]
    private ?string $activites = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2, nullable: true)]
    private ?string $montantTotal = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $partenaires = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $bilan = null;

    #[ORM\Column(length: 20)]
    private ?string $statut = self::STATUT_REALISEE;

    #[ORM\ManyToOne(targetEntity: Projet::class)]
    private ?Projet $projet = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $photos = [];

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $temoignages = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;
        return $this;
    }

    public function getDateDebut(): ?\DateTimeInterface
    {
        return $this->dateDebut;
    }

    public function setDateDebut(\DateTimeInterface $dateDebut): static
    {
        $this->dateDebut = $dateDebut;
        return $this;
    }

    public function getDateFin(): ?\DateTimeInterface
    {
        return $this->dateFin;
    }

    public function setDateFin(?\DateTimeInterface $dateFin): static
    {
        $this->dateFin = $dateFin;
        return $this;
    }

    public function getLieu(): ?string
    {
        return $this->lieu;
    }

    public function setLieu(string $lieu): static
    {
        $this->lieu = $lieu;
        return $this;
    }

    public function getContexte(): ?string
    {
        return $this->contexte;
    }

    public function setContexte(string $contexte): static
    {
        $this->contexte = $contexte;
        return $this;
    }

    public function getObjectif(): ?string
    {
        return $this->objectif;
    }

    public function setObjectif(string $objectif): static
    {
        $this->objectif = $objectif;
        return $this;
    }

    public function getActivites(): ?string
    {
        return $this->activites;
    }

    public function setActivites(string $activites): static
    {
        $this->activites = $activites;
        return $this;
    }

    public function getMontantTotal(): ?string
    {
        return $this->montantTotal;
    }

    public function setMontantTotal(?string $montantTotal): static
    {
        $this->montantTotal = $montantTotal;
        return $this;
    }

    public function getPartenaires(): ?string
    {
        return $this->partenaires;
    }

    public function setPartenaires(?string $partenaires): static
    {
        $this->partenaires = $partenaires;
        return $this;
    }

    public function getBilan(): ?string
    {
        return $this->bilan;
    }

    public function setBilan(?string $bilan): static
    {
        $this->bilan = $bilan;
        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        if (!in_array($statut, [self::STATUT_REALISEE, self::STATUT_EN_COURS, self::STATUT_PLANIFIEE])) {
            throw new \InvalidArgumentException("Statut invalide");
        }
        $this->statut = $statut;
        return $this;
    }

    public function getProjet(): ?Projet
    {
        return $this->projet;
    }

    public function setProjet(?Projet $projet): static
    {
        $this->projet = $projet;
        return $this;
    }

    public function getPhotos(): ?array
    {
        return $this->photos;
    }

    public function setPhotos(?array $photos): static
    {
        $this->photos = $photos;
        return $this;
    }

    /**
     * Ajoute une photo à la liste des photos
     */
    public function addPhoto(string $photo): self
    {
        if (!in_array($photo, $this->photos, true)) {
            $this->photos[] = $photo;
        }
        return $this;
    }

    /**
     * Supprime une photo de la liste des photos
     */
    public function removePhoto(string $photo): self
    {
        if (($key = array_search($photo, $this->photos, true)) !== false) {
            unset($this->photos[$key]);
            $this->photos = array_values($this->photos); // Réindexe le tableau
        }
        return $this;
    }

    public function getTemoignages(): ?string
    {
        return $this->temoignages;
    }

    public function setTemoignages(?string $temoignages): static
    {
        $this->temoignages = $temoignages;
        return $this;
    }

    /**
     * Retourne le libellé du statut
     */
    public function getLibelleStatut(): string
    {
        $statuts = [
            self::STATUT_REALISEE => 'Réalisée',
            self::STATUT_EN_COURS => 'En cours',
            self::STATUT_PLANIFIEE => 'Planifiée',
        ];
        return $statuts[$this->statut] ?? 'Inconnu';
    }

    /**
     * Vérifie si l'action est terminée
     */
    public function estTerminee(): bool
    {
        return $this->statut === self::STATUT_REALISEE;
    }

    /**
     * Vérifie si l'action est en cours
     */
    public function estEnCours(): bool
    {
        return $this->statut === self::STATUT_EN_COURS;
    }

    /**
     * Vérifie si l'action est planifiée
     */
    public function estPlanifiee(): bool
    {
        return $this->statut === self::STATUT_PLANIFIEE;
    }
}
