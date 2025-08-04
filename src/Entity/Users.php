<?php

namespace App\Entity;

use App\Repository\UsersRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
#[ORM\Entity(repositoryClass: UsersRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Users implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\Column(length: 255)]
    private ?string $Nom = null;

    #[ORM\Column(length: 255)]
    private ?string $prenom = null;

    #[ORM\Column(length: 255)]
    private ?string $role = null;

    #[ORM\ManyToOne(inversedBy: 'users')]
    private ?Service $service = null;

    #[ORM\Column]
    private ?\DateTime $createdAt = null;

    #[ORM\Column]
    private ?\DateTime $updatedAt = null;

    /**
     * @var Collection<int, Claims>
     */
    #[ORM\OneToMany(targetEntity: Claims::class, mappedBy: 'user')]
    private Collection $claims;

    /**
     * @var Collection<int, Claims>
     */
    #[ORM\OneToMany(targetEntity: Claims::class, mappedBy: 'employee')]
    private Collection $assignedClaims;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
        $this->claims = new ArrayCollection();
        $this->assignedClaims = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->Nom;
    }

    public function setNom(string $Nom): static
    {
        $this->Nom = $Nom;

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

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(string $role): static
    {
        $this->role = $role;

        return $this;
    }

    public function getService(): ?Service
    {
        return $this->service;
    }

    public function setService(?Service $service): static
    {
        $this->service = $service;

        return $this;
    }

    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTime $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTime $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    // Gestion des timestamps
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateTimestamps(): void
    {
        $this->updatedAt = new \DateTime();
        if ($this->createdAt === null) {
            $this->createdAt = new \DateTime();
        }
    }

    /**
     * @return Collection<int, Claims>
     */
    public function getClaims(): Collection
    {
        return $this->claims;
    }

    public function addClaim(Claims $claim): static
    {
        if (!$this->claims->contains($claim)) {
            $this->claims->add($claim);
            $claim->setUser($this);
        }

        return $this;
    }

    public function removeClaim(Claims $claim): static
    {
        if ($this->claims->removeElement($claim)) {
            if ($claim->getUser() === $this) {
                $claim->setUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Claims>
     */
    public function getAssignedClaims(): Collection
    {
        return $this->assignedClaims;
    }

    public function addAssignedClaim(Claims $assignedClaim): static
    {
        if (!$this->assignedClaims->contains($assignedClaim)) {
            $this->assignedClaims->add($assignedClaim);
            $assignedClaim->setEmployee($this);
        }

        return $this;
    }

    public function removeAssignedClaim(Claims $assignedClaim): static
    {
        if ($this->assignedClaims->removeElement($assignedClaim)) {
            if ($assignedClaim->getEmployee() === $this) {
                $assignedClaim->setEmployee(null);
            }
        }

        return $this;
    }


    public function getRoles(): array
{
    return [$this->role]; // ou ['ROLE_' . strtoupper($this->role)] si tu veux suivre la convention Symfony
}

public function eraseCredentials(): void
{
    // Si tu stockes des données temporaires sensibles, efface-les ici.
    // Sinon, cette méthode peut rester vide.
}

public function getUserIdentifier(): string
{
    return $this->email; // ou un autre identifiant unique
}

}
