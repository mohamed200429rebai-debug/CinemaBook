<?php
namespace App\Entity;

use App\Repository\ReservationRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ReservationRepository::class)]
class Reservation
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;
    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Screening $screening = null;
    #[ORM\Column]
    #[Assert\Range(min: 1, max: 10)]
    private int $numberOfTickets = 1;
    #[ORM\Column]
    private int $totalPrice = 0;
    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;
    #[ORM\Column(length: 20)]
    private string $status = 'En attente';

    public function __construct() { $this->createdAt = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $v): static { $this->user = $v; return $this; }
    public function getScreening(): ?Screening { return $this->screening; }
    public function setScreening(?Screening $v): static { $this->screening = $v; return $this; }
    public function getNumberOfTickets(): int { return $this->numberOfTickets; }
    public function setNumberOfTickets(int $v): static { $this->numberOfTickets = $v; return $this; }
    public function getTotalPrice(): int { return $this->totalPrice; }
    public function setTotalPrice(int $v): static { $this->totalPrice = $v; return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function getStatus(): string { return $this->status; }
    public function setStatus(string $v): static { $this->status = $v; return $this; }
}
