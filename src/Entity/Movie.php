<?php
namespace App\Entity;

use App\Repository\MovieRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: MovieRepository::class)]
class Movie
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
    #[ORM\Column(length: 140)]
    #[Assert\NotBlank]
    private ?string $title = null;
    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank]
    private ?string $description = null;
    #[ORM\Column]
    #[Assert\Positive]
    private int $duration = 90;
    #[ORM\Column(length: 60)]
    #[Assert\NotBlank]
    private ?string $genre = null;
    #[ORM\Column(type: 'date')]
    private ?\DateTimeInterface $releaseDate = null;
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $poster = null;
    #[ORM\Column]
    private bool $isActive = true;
    #[ORM\OneToMany(mappedBy: 'movie', targetEntity: Screening::class, orphanRemoval: true)]
    private Collection $screenings;
    #[ORM\OneToMany(mappedBy: 'movie', targetEntity: Review::class, orphanRemoval: true)]
    private Collection $reviews;

    public function __construct() { $this->screenings = new ArrayCollection(); $this->reviews = new ArrayCollection(); }
    public function getId(): ?int { return $this->id; }
    public function getTitle(): ?string { return $this->title; }
    public function setTitle(string $v): static { $this->title = $v; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(string $v): static { $this->description = $v; return $this; }
    public function getDuration(): int { return $this->duration; }
    public function setDuration(int $v): static { $this->duration = $v; return $this; }
    public function getGenre(): ?string { return $this->genre; }
    public function setGenre(string $v): static { $this->genre = $v; return $this; }
    public function getReleaseDate(): ?\DateTimeInterface { return $this->releaseDate; }
    public function setReleaseDate(?\DateTimeInterface $v): static { $this->releaseDate = $v; return $this; }
    public function getPoster(): ?string { return $this->poster; }
    public function setPoster(?string $v): static { $this->poster = $v; return $this; }
    public function isActive(): bool { return $this->isActive; }
    public function setIsActive(bool $v): static { $this->isActive = $v; return $this; }
    public function getScreenings(): Collection { return $this->screenings; }
    public function getReviews(): Collection { return $this->reviews; }
    public function __toString(): string { return (string) $this->title; }
}
