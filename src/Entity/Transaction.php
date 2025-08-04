<?php

namespace App\Entity;

use App\Repository\TransactionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TransactionRepository::class)]
class Transaction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?float $montant = null;

    #[ORM\Column]
    private ?\DateTime $dateTransaction = null;

    #[ORM\Column(length: 255)]
    private ?string $refTransaction = null;

    #[ORM\Column(length: 50)]
    private ?string $etat = 'en_attente';

    #[ORM\OneToOne(inversedBy: 'transaction', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Don $don = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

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

    public function getDateTransaction(): ?\DateTime
    {
        return $this->dateTransaction;
    }

    public function setDateTransaction(\DateTime $dateTransaction): static
    {
        $this->dateTransaction = $dateTransaction;

        return $this;
    }

    public function getRefTransaction(): ?string
    {
        return $this->refTransaction;
    }

    public function setRefTransaction(string $refTransaction): static
    {
        $this->refTransaction = $refTransaction;

        return $this;
    }

    public function getEtat(): ?string
    {
        return $this->etat;
    }

    public function setEtat(string $etat): static
    {
        $this->etat = $etat;

        return $this;
    }

    public function getDon(): ?Don
    {
        return $this->don;
    }

    public function setDon(?Don $don): static
    {
        $this->don = $don;

        return $this;
    }

    /**
     * Génère une référence de transaction unique
     */
    public function generateRefTransaction(): string
    {
        $date = new \DateTime();
        $timestamp = $date->format('YmdHis');
        $random = substr(md5(uniqid()), 0, 6);
        
        return 'TX' . $timestamp . $random;
    }

    public function getRelation(): ?Don
    {
        return $this->relation;
    }

    public function setRelation(?Don $relation): static
    {
        $this->relation = $relation;

        return $this;
    }
}
