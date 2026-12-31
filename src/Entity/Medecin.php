<?php

namespace App\Entity;

use App\Repository\MedecinRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: MedecinRepository::class)]
class Medecin
{
    public function __construct()
{
    $this->rendezVous = new ArrayCollection();
}
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $prenom = null;

    #[ORM\Column(length: 255)]
    private ?string $specialite = null;

    #[ORM\Column(length: 255)]
    private ?string $telephone = null;
#[ORM\OneToMany(mappedBy: 'medecin', targetEntity: RendezVous::class)]
private Collection $rendezVous;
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

    public function getSpecialite(): ?string
    {
        return $this->specialite;
    }

    public function setSpecialite(string $specialite): static
    {
        $this->specialite = $specialite;

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
    }
    public function getRendezVous(): Collection
{
    return $this->rendezVous;
}

public function addRendezVous(RendezVous $rendezVous): static
{
    if (!$this->rendezVous->contains($rendezVous)) {
        $this->rendezVous->add($rendezVous);
        $rendezVous->setMedecin($this);
    }

    return $this;
}

public function removeRendezVous(RendezVous $rendezVous): static
{
    if ($this->rendezVous->removeElement($rendezVous)) {
        if ($rendezVous->getMedecin() === $this) {
            $rendezVous->setMedecin(null);
        }
    }

    return $this;
}
}
