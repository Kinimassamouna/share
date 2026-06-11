<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[UniqueEntity(fields: ['email'], message: 'There is already an account with this email')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $prenom = null;

    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column]
    private array $roles = [];

    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateInscription = null;

    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Fichier::class)]
    private Collection $fichiers;

    #[ORM\ManyToMany(targetEntity: self::class, mappedBy: 'demander')]
    private Collection $usersDemande;

    #[ORM\JoinTable(name: "user_demande")]
    #[ORM\JoinColumn(name: 'user_id', referencedColumnName: 'id')]
    #[ORM\InverseJoinColumn(name: 'demander_id', referencedColumnName: 'id')]
    #[ORM\ManyToMany(targetEntity: self::class, inversedBy: 'usersDemande')]
    private Collection $demander;

    #[ORM\ManyToMany(targetEntity: self::class, mappedBy: 'accepter')]
    private Collection $userAccepte;

    #[ORM\JoinTable(name: "user_accepter")]
    #[ORM\JoinColumn(name: 'user_id', referencedColumnName: 'id')]
    #[ORM\InverseJoinColumn(name: 'accepter_id', referencedColumnName: 'id')]
    #[ORM\ManyToMany(targetEntity: self::class, inversedBy: 'userAccepte')]
    private Collection $accepter;

    /**
     * @var Collection<int, Message>
     */
    #[ORM\OneToMany(targetEntity: Message::class, mappedBy: 'author')]
    private Collection $messages;

    #[ORM\Column(length: 255)]
    private ?string $Statut_Actuel = null;

    /**
     * @var Collection<int, StatutUtilisateur>
     */
    #[ORM\OneToMany(targetEntity: StatutUtilisateur::class, mappedBy: 'utilisateur')]
    private Collection $statutUtilisateurs;

    public function __construct()
    {
        $this->fichiers = new ArrayCollection();
        $this->demander = new ArrayCollection();
        $this->usersDemande = new ArrayCollection();
        $this->accepter = new ArrayCollection();
        $this->userAccepte = new ArrayCollection();
        $this->dateInscription = new \DateTime(); // Initialisation ici
        $this->messages = new ArrayCollection();
        $this->statutUtilisateurs = new ArrayCollection();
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

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';
        return array_unique($roles);
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;
        return $this;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null; // Décommentez si vous avez une propriété plainPassword
    }

    public function getDateInscription(): ?\DateTimeInterface
    {
        return $this->dateInscription;
    }

    public function setDateInscription(\DateTimeInterface $dateInscription): static
    {
        $this->dateInscription = $dateInscription;
        return $this;
    }

    /**
     * @return Collection<int, Fichier>
     */
    public function getFichiers(): Collection
    {
        return $this->fichiers;
    }

    public function addFichier(Fichier $fichier): static
    {
        if (!$this->fichiers->contains($fichier)) {
            $this->fichiers->add($fichier);
            $fichier->setUser($this);
        }
        return $this;
    }

    public function removeFichier(Fichier $fichier): static
    {
        if ($this->fichiers->removeElement($fichier)) {
            if ($fichier->getUser() === $this) {
                $fichier->setUser(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getDemander(): Collection
    {
        return $this->demander;
    }

    public function addDemander(self $demander): static
    {
        if (!$this->demander->contains($demander)) {
            $this->demander->add($demander);
        }

        return $this;
    }

    public function removeDemander(self $demander): static
    {
        $this->demander->removeElement($demander);

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getUsersDemande(): Collection
    {
        return $this->usersDemande;
    }

    public function addUsersDemande(self $usersDemande): static
    {
        if (!$this->usersDemande->contains($usersDemande)) {
            $this->usersDemande->add($usersDemande);
            $usersDemande->addDemander($this);
        }

        return $this;
    }

    public function removeUsersDemande(self $usersDemande): static
    {
        if ($this->usersDemande->removeElement($usersDemande)) {
            $usersDemande->removeDemander($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getAccepter(): Collection
    {
        return $this->accepter;
    }

    public function addAccepter(self $accepter): static
    {
        if (!$this->accepter->contains($accepter)) {
            $this->accepter->add($accepter);
        }

        return $this;
    }

    public function removeAccepter(self $accepter): static
    {
        $this->accepter->removeElement($accepter);

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getUserAccepte(): Collection
    {
        return $this->userAccepte;
    }

    public function addUserAccepte(self $userAccepte): static
    {
        if (!$this->userAccepte->contains($userAccepte)) {
            $this->userAccepte->add($userAccepte);
            $userAccepte->addAccepter($this);
        }

        return $this;
    }

    public function removeUserAccepte(self $userAccepte): static
    {
        if ($this->userAccepte->removeElement($userAccepte)) {
            $userAccepte->removeAccepter($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Message>
     */
    public function getMessages(): Collection
    {
        return $this->messages;
    }

    public function addMessage(Message $message): static
    {
        if (!$this->messages->contains($message)) {
            $this->messages->add($message);
            $message->setAuthor($this);
        }

        return $this;
    }

    public function removeMessage(Message $message): static
    {
        if ($this->messages->removeElement($message)) {
            // set the owning side to null (unless already changed)
            if ($message->getAuthor() === $this) {
                $message->setAuthor(null);
            }
        }

        return $this;
    }

    public function getRow(){
        return array($this->nom, $this->prenom, $this->email);
    }

    public function getHeader(){
        return array('Nom', 'Prénom', 'Email');
    }

    public function getStatutActuel(): ?string
    {
        return $this->Statut_Actuel;
    }

    public function setStatutActuel(string $Statut_Actuel): static
    {
        $this->Statut_Actuel = $Statut_Actuel;

        return $this;
    }

    /**
     * @return Collection<int, StatutUtilisateur>
     */
    public function getStatutUtilisateurs(): Collection
    {
        return $this->statutUtilisateurs;
    }

    public function addStatutUtilisateur(StatutUtilisateur $statutUtilisateur): static
    {
        if (!$this->statutUtilisateurs->contains($statutUtilisateur)) {
            $this->statutUtilisateurs->add($statutUtilisateur);
            $statutUtilisateur->setUtilisateur($this);
        }

        return $this;
    }

    public function removeStatutUtilisateur(StatutUtilisateur $statutUtilisateur): static
    {
        if ($this->statutUtilisateurs->removeElement($statutUtilisateur)) {
            // set the owning side to null (unless already changed)
            if ($statutUtilisateur->getUtilisateur() === $this) {
                $statutUtilisateur->setUtilisateur(null);
            }
        }

        return $this;
    }
}