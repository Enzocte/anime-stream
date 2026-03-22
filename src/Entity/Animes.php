<?php

namespace App\Entity;

use App\Repository\AnimeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: AnimeRepository::class)]
class Animes
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['anime:list', 'anime:detail'])]
    private ?string $nom = null;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['anime:list', 'anime:detail'])]
    private ?string $description = null;

    #[ORM\Column(length: 50, options: ["default" => "Ongoing"])]
    #[Groups(['anime:list', 'anime:detail'])]
    private ?string $status = 'Ongoing';

    #[ORM\Column(length: 255, name: 'image_path', nullable: true)]
    #[Groups(['anime:list', 'anime:detail'])]
    private ?string $imagePath = null;

    #[ORM\ManyToMany(targetEntity: Categories::class, inversedBy: 'animes')]
    #[ORM\JoinTable(name: 'anime_categories',
        joinColumns: [new ORM\JoinColumn(name: 'anime_id', referencedColumnName: 'id')],
        inverseJoinColumns: [new ORM\JoinColumn(name: 'categorie_id', referencedColumnName: 'id')]
    )]
    private Collection $categories;

    public function __construct()
    {
        $this->categories = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;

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

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getimage_path(): ?string
    {
        return $this->imagePath;
    }

    public function setimage_path(?string $imagePath): self
    {
        $this->imagePath = $imagePath;
        return $this;
    }

    /**
     * @return Collection<int, Categories>
     */
    public function getCategories(): Collection
    {
        return $this->categories;
    }

    public function addCategory(Categories $category): static
    {
        if (!$this->categories->contains($category)) {
            $this->categories->add($category);
            $category->addAnime($this);
        }

        return $this;
    }

    public function removeCategory(Categories $category): static
    {
        if ($this->categories->removeElement($category)) {
            $category->removeAnime($this);
        }

        return $this;
    }
}