<?php

namespace App\Entity;

use App\Entity\Projet;
use App\Entity\TypeDon;
use App\Entity\Utilisateur;
use App\Repository\DonRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DonRepository::class)]
class Don
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $date = null;

    #[ORM\ManyToOne(inversedBy: 'dons')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Projet $projet = null;

    #[ORM\ManyToOne(inversedBy: 'dons')]
    private ?TypeDon $typeDon = null;

    #[ORM\ManyToOne(inversedBy: 'dons')]
    private ?Utilisateur $donateur = null;

    #[ORM\OneToOne(mappedBy: 'don', cascade: ['persist', 'remove'])]
    private ?Transaction $transaction = null;

    #[ORM\Column(type: 'float')]
    private ?float $montant = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    /**
     * @var Collection<int, Materiel>
     */
    #[ORM\OneToMany(targetEntity: Materiel::class, mappedBy: 'relation')]
    private Collection $materiels;

    public function __construct()
    {
        $this->materiels = new ArrayCollection();
        $this->date = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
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

    public function getProjet(): ?Projet
    {
        return $this->projet;
    }

    public function setProjet(?Projet $projet): static
    {
        $this->projet = $projet;

        return $this;
    }

    public function getTypeDon(): ?TypeDon
    {
        return $this->typeDon;
    }

    public function setTypeDon(?TypeDon $typeDon): static
    {
        $this->typeDon = $typeDon;

        return $this;
    }

    public function getDonateur(): ?Utilisateur
    {
        return $this->donateur;
    }

    public function setDonateur(?Utilisateur $donateur): static
    {
        $this->donateur = $donateur;

        return $this;
    }

    public function getTransaction(): ?Transaction
    {
        return $this->transaction;
    }

    public function setTransaction(?Transaction $transaction): static
    {
        $this->transaction = $transaction;
        
        // Si la transaction existe et n'est pas déjà liée à ce don
        if ($transaction && $transaction->getDon() !== $this) {
            $transaction->setDon($this);
        }

        return $this;
    }

    public function getMontant(): ?float
    {
        return $this->montant;
    }

    public function setMontant(float $montant): static
    {
        $this->montant = $montant;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return Collection<int, Materiel>
     */
    public function getMateriels(): Collection
    {
        return $this->materiels;
    }

    public function addMateriel(Materiel $materiel): static
    {
        if (!$this->materiels->contains($materiel)) {
            $this->materiels->add($materiel);
            $materiel->setDon($this);
        }

        return $this;
    }

    public function removeMateriel(Materiel $materiel): static
    {
        if ($this->materiels->removeElement($materiel)) {
            // set the owning side to null (unless already changed)
            if ($materiel->getRelation() === $this) {
                $materiel->setRelation(null);
            }
        }

        return $this;
    }
}
