<?php

namespace App\Entity;

use App\Repository\ShopRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ShopRepository::class)]
#[ORM\Table(name: 'shops')]
#[ORM\UniqueConstraint(name: 'uniq_admin_email', columns: ['email'])]
#[ORM\UniqueConstraint(name: 'uniq_admin', columns: ['admin_id'])]
#[ORM\Constraint(name: 'chk_shop_admin', columns: ['admin_id'], expression: 'admin_id IS NOT NULL')]
#[ORM\Constraint(name: 'chk_shop_status', columns: ['status'], expression: "status IN (\'IN_FUNCTION\', \'MAINTENANCE\', \'PERMANENTLY_CLOSED\')")]

class Shop
{
    public const STATUS_IN_FUNCTION = 'IN_FUNCTION';
    public const STATUS_MAINTENANCE = 'MAINTENANCE';
    public const STATUS_PERMANENTLY_CLOSED = 'PERMANENTLY_CLOSED';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private string $name = '';

    #[ORM\Column(length: 255)]
    private string $shortDescription = '';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $fullDescription = null;

    #[ORM\Column(unique: true, length: 180)]
    private string $email = '';

    #[ORM\Column(length: 30)]
    private string $status = self::STATUS_IN_FUNCTION;

    #[ORM\Column(type: Types::DATETIMETZ_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: Types::DATETIMETZ_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\OneToOne(inversedBy: 'adminOfShop', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(unique: true, nullable: false)]
    private ?User $admin = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = trim($name);

        return $this;
    }

    public function getShortDescription(): string
    {
        return $this->shortDescription;
    }

    public function setShortDescription(?string $shortDescription): static
    {
        $this->shortDescription = $shortDescription;

        return $this;
    }

    public function getFullDescription(): ?string
    {
        return $this->fullDescription;
    }

    public function setFullDescription(?string $fullDescription): static
    {
        $this->fullDescription = $fullDescription;

        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = mb_strtolower(trim($email));

        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $allowedStatuses = [
            self::STATUS_IN_FUNCTION,
            self::STATUS_MAINTENANCE,
            self::STATUS_PERMANENTLY_CLOSED,
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new \InvalidArgumentException('Statut de la boutique invalide.');
        }

        $this->status = $status;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function getAdmin(): ?User
    {
        return $this->admin;
    }

    public function setAdmin(User $admin): static
    {
        $this->admin = $admin;

        return $this;
    }
}
