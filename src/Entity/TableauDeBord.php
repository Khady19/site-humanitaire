<?php

namespace App\Entity;

use App\Repository\TableauDeBordRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TableauDeBordRepository::class)]
class TableauDeBord
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $date = null;

    #[ORM\Column]
    private ?int $nombreProjets = null;

    #[ORM\Column]
    private ?int $nombreCampagnes = null;

    #[ORM\Column]
    private ?int $nombreBenevoles = null;

    #[ORM\Column]
    private ?float $montantTotalDons = null;

    #[ORM\Column]
    private ?int $nombreMissions = null;

    public function __construct()
    {
        $this->date = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;
        return $this;
    }

    public function getNombreProjets(): ?int
    {
        return $this->nombreProjets;
    }

    public function setNombreProjets(int $nombreProjets): static
    {
        $this->nombreProjets = $nombreProjets;
        return $this;
    }

    public function getNombreCampagnes(): ?int
    {
        return $this->nombreCampagnes;
    }

    public function setNombreCampagnes(int $nombreCampagnes): static
    {
        $this->nombreCampagnes = $nombreCampagnes;
        return $this;
    }

    public function getNombreBenevoles(): ?int
    {
        return $this->nombreBenevoles;
    }

    public function setNombreBenevoles(int $nombreBenevoles): static
    {
        $this->nombreBenevoles = $nombreBenevoles;
        return $this;
    }

    public function getMontantTotalDons(): ?float
    {
        return $this->montantTotalDons;
    }

    public function setMontantTotalDons(float $montantTotalDons): static
    {
        $this->montantTotalDons = $montantTotalDons;
        return $this;
    }

    public function getNombreMissions(): ?int
    {
        return $this->nombreMissions;
    }

    public function setNombreMissions(int $nombreMissions): static
    {
        $this->nombreMissions = $nombreMissions;
        return $this;
    }
}
