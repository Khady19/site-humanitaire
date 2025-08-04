<?php

namespace App\Entity;

use App\Entity\Benevole;
use App\Repository\MissionBeneficiaireRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MissionBeneficiaireRepository::class)]
#[ORM\Table(name: '`mission_beneficiaire`')]
class MissionBeneficiaire
{
    #[ORM\Id]
    #[ORM\Column(type: Types::INTEGER)]
    #[ORM\GeneratedValue]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'missions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Benevole $benevole = null;

    #[ORM\ManyToOne(inversedBy: 'beneficiaires')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Mission $mission = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $dateAssignment = null;

    #[ORM\Column(length: 255)]
    private ?string $statut = 'en_attente'; // en_attente, accepte, refuse, complete

    #[ORM\PrePersist]
    public function prePersist(): void
    {
        $this->dateAssignment = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBenevole(): ?Benevole
    {
        return $this->benevole;
    }

    public function setBenevole(?Benevole $benevole): static
    {
        $this->benevole = $benevole;
        return $this;
    }

    public function getMission(): ?Mission
    {
        return $this->mission;
    }

    public function setMission(?Mission $mission): static
    {
        $this->mission = $mission;
        return $this;
    }

    public function getDateAssignment(): ?\DateTime
    {
        return $this->dateAssignment;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;
        return $this;
    }
}
