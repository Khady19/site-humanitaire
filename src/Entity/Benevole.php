<?php

namespace App\Entity;

use App\Repository\BenevoleRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: BenevoleRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Benevole
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $prenom = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(length: 20)]
    private ?string $telephone = null;

    #[ORM\Column(length: 255)]
    private ?string $adresse = null;

    #[ORM\Column(length: 255)]
    private ?string $ville = null;

    #[ORM\Column(length: 255)]
    private ?string $pays = null;

    #[ORM\Column(length: 255)]
    private ?string $statut = 'en_attente';

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $dateInscription = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $motivation = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $competences = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $disponibilite = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $domaineInteret = null;

    #[ORM\OneToMany(mappedBy: 'benevole', targetEntity: MissionBeneficiaire::class)]
    private Collection $missions;

    #[ORM\PrePersist]
    public function prePersist(): void
    {
        $this->dateInscription = new \DateTime();
    }

    public function __construct()
    {
        $this->missions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string { return $this->nom; }
    public function setNom(string $nom): static { $this->nom = $nom; return $this; }

    public function getPrenom(): ?string { return $this->prenom; }
    public function setPrenom(string $prenom): static { $this->prenom = $prenom; return $this; }

    public function getFullName(): string { return $this->prenom . ' ' . $this->nom; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $email): static { $this->email = $email; return $this; }

    public function getTelephone(): ?string { return $this->telephone; }
    public function setTelephone(string $telephone): static { $this->telephone = $telephone; return $this; }

    public function getAdresse(): ?string { return $this->adresse; }
    public function setAdresse(string $adresse): static { $this->adresse = $adresse; return $this; }

    public function getVille(): ?string { return $this->ville; }
    public function setVille(string $ville): static { $this->ville = $ville; return $this; }

    public function getPays(): ?string { return $this->pays; }
    public function setPays(string $pays): static { $this->pays = $pays; return $this; }

    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(string $statut): static { $this->statut = $statut; return $this; }

    public function getDateInscription(): ?\DateTime { return $this->dateInscription; }

    public function setMotivation(?string $motivation): static { $this->motivation = $motivation; return $this; }
    public function getMotivation(): ?string { return $this->motivation; }

    public function setCompetences(?string $competences): static { $this->competences = $competences; return $this; }
    public function getCompetences(): ?string { return $this->competences; }

    public function setDisponibilite(?string $disponibilite): static { $this->disponibilite = $disponibilite; return $this; }
    public function getDisponibilite(): ?string { return $this->disponibilite; }

    public function setDomaineInteret(?string $domaineInteret): static { $this->domaineInteret = $domaineInteret; return $this; }
    public function getDomaineInteret(): ?string { return $this->domaineInteret; }

    /**
     * @return Collection<int, MissionBeneficiaire>
     */
    public function getMissions(): Collection
    {
        return $this->missions;
    }

    public function addMission(MissionBeneficiaire $mission): static
    {
        if (!$this->missions->contains($mission)) {
            $this->missions->add($mission);
            $mission->setBenevole($this);
        }
        return $this;
    }

    public function removeMission(MissionBeneficiaire $mission): static
    {
        if ($this->missions->removeElement($mission)) {
            if ($mission->getBenevole() === $this) {
                $mission->setBenevole(null);
            }
        }
        return $this;
    }
}
