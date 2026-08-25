<?php

namespace App\Entities;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Str;
use JsonSerializable;
use Override;

#[ORM\Entity]
#[ORM\Table(name: 'users')]
class User implements Authenticatable, JsonSerializable
{
    #[ORM\Id]
    #[ORM\Column(type: Types::GUID, unique: true)]
    private string $id;

    #[ORM\Column(type: 'string')]
    private string $password;

    #[ORM\Column(type: 'string')]
    private string $name;

    #[ORM\Column(type: 'string')]
    private string $email;

    #[ORM\Column(type: 'datetime')]
    private \DateTime $email_verified_at;

    #[ORM\Column(type: 'datetime')]
    private \DateTime $created_at;

    #[ORM\Column(type: 'datetime')]
    private \DateTime $updated_at;

    public function __construct()
    {
        $this->id = Str::uuid();
    }

    #[Override]
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
        ];
    }

    #[Override]
    public function getAuthIdentifierName(): string
    {
        return 'id';
    }

    #[Override]
    public function getAuthIdentifier(): mixed
    {
        return $this->id;
    }

    #[Override]
    public function getAuthPasswordName(): string
    {
        return 'password';
    }

    #[Override]
    public function getAuthPassword(): string
    {
        return $this->password;
    }

    #[Override]
    public function getRememberToken(): ?string
    {
        return null; // Implementar solo si usas la casilla "recuérdame"
    }

    #[Override]
    public function setRememberToken($value): void
    {
        // Implementar solo si usas la casilla "recuérdame"
    }

    #[Override]
    public function getRememberTokenName(): string
    {
        return '';
    }

    public function setId(string $id): void
    {
        $this->id = $id;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    #[ORM\PrePersist]
    public function prePersist(): void
    {
        $this->created_at = new \DateTime();
        $this->updated_at = new \DateTime();
    }

    #[ORM\PreUpdate]
    public function preUpdate(): void
    {
        $this->updated_at = new \DateTime();
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    /**
     * Convert the entity into a native PHP array.
     * Excludes sensitive data like the password hash.
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
        ];
    }

    public function getId(): string
    {
        return  $this->id;
    }

    public function getEmail(): string
    {
        return  $this->email;
    }
}
