<?php
namespace App\Entity;

use App\Repository\ScreeningRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ScreeningRepository::class)]
class Screening
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
    #[ORM\ManyToOne(inversedBy: 'screenings')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Movie $movie = null;
    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $startsAt = null;
    #[ORM\Column(length: 40)]
    #[Assert\NotBlank]
    private ?string $room = null;
    #[ORM\Column]
    #[Assert\Positive]
    private int $ticketPrice = 15;
    #[ORM\Column]
    #[Assert\Positive]
    private int $totalSeats = 60;
    #[ORM\OneToMany(mappedBy: 'screening', targetEntity: Reservation::class)]
    private Collection $reservations;

    public function __construct() { $this->reservations = new ArrayCollection(); }
    public function getId(): ?int { return $this->id; }
    public function getMovie(): ?Movie { return $this->movie; }
    public function setMovie(?Movie $v): static { $this->movie = $v; return $this; }
    public function getStartsAt(): ?\DateTimeInterface { return $this->startsAt; }
    public function setStartsAt(?\DateTimeInterface $v): static { $this->startsAt = $v; return $this; }
    public function getRoom(): ?string { return $this->room; }
    public function setRoom(string $v): static { $this->room = $v; return $this; }
    public function getTicketPrice(): int { return $this->ticketPrice; }
    public function setTicketPrice(int $v): static { $this->ticketPrice = $v; return $this; }
    public function getTotalSeats(): int { return $this->totalSeats; }
    public function setTotalSeats(int $v): static { $this->totalSeats = $v; return $this; }
    public function getReservations(): Collection { return $this->reservations; }
    public function __toString(): string { return ($this->movie?->getTitle() ?? 'Séance').' — '.($this->startsAt?->format('d/m/Y H:i') ?? ''); }
}
