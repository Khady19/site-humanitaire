<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
class Utilisateur implements UserInterface, PasswordAuthenticatedUserInterface
{
    // Constantes des rôles
    public const ROLE_DONATEUR = 'ROLE_DONATEUR';
    public const ROLE_BENEVOLE = 'ROLE_BENEVOLE';
    public const ROLE_PARTENAIRE = 'ROLE_PARTENAIRE';
    public const ROLE_ADMIN = 'ROLE_ADMIN';
    public const ROLE_CHEF_PROJET = 'ROLE_CHEF_PROJET';

    // Rôle par défaut
    public const ROLE_DEFAULT = self::ROLE_DONATEUR;
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $nom = null;

    #[ORM\Column(length: 30)]
    private ?string $prenom = null;

    #[ORM\Column(length: 70, unique: true)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $adresse = null;

    #[ORM\Column(type: 'json')]
    private array $roles = [self::ROLE_DEFAULT];

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    /**
     * @var Compte
     */
    #[ORM\OneToOne(targetEntity: Compte::class, mappedBy: 'utilisateur', cascade: ['persist', 'remove'])]
    private ?Compte $compte = null;

    /**
     * @var Collection<int, Don>
     */
    #[ORM\OneToMany(targetEntity: Don::class, mappedBy: 'donateur')]
    private Collection $dons;

    public function __construct()
    {
        $this->dons = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;
        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;
        return $this;
    }

    public function getRoles(): array
    {
        return $this->roles;
    }

    public function setRoles(array $roles): self
    {
        $this->roles = $roles;
        return $this;
    }

    public function addRole(string $role): self
    {
        if (!in_array($role, $this->roles)) {
            $this->roles[] = $role;
        }
        return $this;
    }

    public function removeRole(string $role): self
    {
        if (false !== $key = array_search($role, $this->roles)) {
            unset($this->roles[$key]);
            $this->roles = array_values($this->roles);
        }
        return $this;
    }

    public function hasRole(string $role): bool
    {
        return in_array($role, $this->roles);
    }

    public function isDonateur(): bool
    {
        return $this->hasRole(self::ROLE_DONATEUR);
    }

    public function isBenevole(): bool
    {
        return $this->hasRole(self::ROLE_BENEVOLE);
    }

    public function isPartenaire(): bool
    {
        return $this->hasRole(self::ROLE_PARTENAIRE);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(self::ROLE_ADMIN);
    }

    public function isChefProjet(): bool
    {
        return $this->hasRole(self::ROLE_CHEF_PROJET);
    }

    public function setAsDonateur(): self
    {
        $this->removeRole(self::ROLE_BENEVOLE);
        $this->removeRole(self::ROLE_PARTENAIRE);
        $this->addRole(self::ROLE_DONATEUR);
        return $this;
    }

    public function setAsBenevole(): self
    {
        $this->removeRole(self::ROLE_DONATEUR);
        $this->removeRole(self::ROLE_PARTENAIRE);
        $this->addRole(self::ROLE_BENEVOLE);
        return $this;
    }

    public function setAsPartenaire(): self
    {
        $this->removeRole(self::ROLE_DONATEUR);
        $this->removeRole(self::ROLE_BENEVOLE);
        $this->addRole(self::ROLE_PARTENAIRE);
        return $this;
    }

    public function setAsChefProjet(): self
    {
        $this->removeRole(self::ROLE_DONATEUR);
        $this->removeRole(self::ROLE_BENEVOLE);
        $this->removeRole(self::ROLE_PARTENAIRE);
        $this->addRole(self::ROLE_CHEF_PROJET);
        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function getCompte(): ?Compte
    {
        return $this->compte;
    }

    public function setCompte(?Compte $compte): static
    {
        $this->compte = $compte;
        return $this;
    }

    // === Implémentation UserInterface & PasswordAuthenticatedUserInterface ===

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function eraseCredentials(): void
    {
        // Si tu stockes temporairement des données sensibles, vide-les ici.
    }
}
