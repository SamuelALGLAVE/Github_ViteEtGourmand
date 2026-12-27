<?php

namespace App\Entity\Menu;

use App\Repository\AllergeneRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: AllergeneRepository::class)]
class Allergene
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var Collection<int, Met>
     */
    #[ORM\ManyToMany(targetEntity: Met::class, mappedBy: 'allergenes')]
    private Collection $mets;

    public function __construct()
    {
        $this->mets = new ArrayCollection();
    }

    /**
     * @return Collection<int, Met>
     */
    public function getMets(): Collection
    {
        return $this->mets;
    }

    public function addMet(Met $met): static
    {
        if (!$this->mets->contains($met)) {
            $this->mets->add($met);
            $met->addAllergene($this);
        }

        return $this;
    }

    public function removeMet(Met $met): static
    {
        if ($this->mets->removeElement($met)) {
            $met->removeAllergene($this);
        }

        return $this;
    }

    #[ORM\Column(length: 50)]
    private ?string $libelle = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(string $libelle): static
    {
        $this->libelle = $libelle;

        return $this;
    }
}
