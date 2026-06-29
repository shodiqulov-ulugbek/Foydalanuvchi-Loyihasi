<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Controller\UserCreateAction;
use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\Post;
use Symfony\Component\Serializer\Attribute\Groups;
use App\State\UserPasswordHasher;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ApiResource
(
    operations:
    [
        new Post(
            processor: UserPasswordHasher::class

        ),
        new GetCollection(),

        new Post
           (controller: UserCreateAction::class,
            name: 'createUser'
            ),
        new Get(
            security: "is_granted('ROLE_ADMIN') || Object ===user"
        ),
        new Delete(),

    ],
    normalizationContext: ['groups'=>['user:read']],
    denormalizationContext: ['groups'=>['user:write']],

)]

class User implements UserInterface, PasswordAuthenticatedUserInterface

{
    #[ORM\Column(length: 255)]
    #[Groups(["user:read", "user:write"])]
    #[Assert\NotBlank(message: 'email bo\'sh bo\'lmasligi kerak.')]
    private ?string $email = null;
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["user:read"])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(["user:read", "user:write"])]
    #[Assert\NotBlank(message: 'fullname bo\'sh bo\'lmasligi kerak.')]
    private ?string $fullname = null;

    #[ORM\Column]
    #[Groups(["user:read", "user:write"])]
    #[Assert\NotBlank(message: 'parol bo\'sh bo\'lmasligi kerak.')]
    private ?string $password = null;
    #[ORM\Column(length: 255)]
    #[Groups(["user:read", "user:write"])]
    private ?string $surname = null;

    #[ORM\Column]
    #[Groups(["user:read", "user:write"])]
    private ?int $age = null;


    #[ORM\Column]
    #[Groups(["user:read", "user:write"])]
    private ?string $plainPassword = null;



    public function getPlainPassword(): ?string { return $this->plainPassword; }

    public function setPlainPassword(?string $plainPassword): self
    {
        $this->plainPassword = $plainPassword;

        // Agar parol kiritilgan bo'lsa, uni shifrlab, $this->password ga saqlaymiz
        if ($plainPassword !== null) {
            // Bu yerda PasswordHasher xizmatidan foydalanish uchun
            // Uni User entity'ga inject qilishingiz yoki alohida servis orqali qilishingiz kerak.
            // Hozircha oddiyroq yo'l:
            $this->password = password_hash($plainPassword, PASSWORD_BCRYPT);
        }

        return $this;
    }


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFullname(): ?string
    {
        return $this->fullname;
    }

    public function setFullname(string $fullname): static
    {
        $this->fullname = $fullname;

        return $this;
    }

    public function getSurname(): ?string
    {
        return $this->surname;
    }

    public function setSurname(string $surname): static
    {
        $this->surname = $surname;

        return $this;
    }

    public function getAge(): ?int
    {
        return $this->age;
    }

    public function setAge(int $age): static
    {
        $this->age = $age;

        return $this;
    }



    public function getRoles(): array
    {
        return ['ROLE_USER']; // Yoki bazadagi rollarni qaytarish
    }

    public function eraseCredentials(): void
    {
        // Agar foydalanuvchida vaqtinchalik ma'lumotlar bo'lsa, ularni tozalash
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email; // Foydalanuvchini aniqlash uchun email yoki username
    }


    // User klassingiz ichiga ushbu metodni qo'shing:

    public function getPassword(): ?string
    {
        return $this->password; // Agar $password degan xususiyatingiz (property) bo'lsa
    }


    public function setPassword(string $password): self
    {
        $this->password = $password;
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
}
