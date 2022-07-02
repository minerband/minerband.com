<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiFilter;
use ApiPlatform\Core\Annotation\ApiResource;
use App\Repository\UserRepository;
use Carbon\Carbon;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use ApiPlatform\Core\Bridge\Doctrine\Orm\Filter\SearchFilter;

/**
 *  @ApiResource(
 *     collectionOperations={"get"},
 *     itemOperations={
 *          "get"={
 *               "normalization_context"={"groups"={"user:read", "user:item:get"}}
 *          },
 *          "put"
 *     },
 *     normalizationContext={"groups"={"user:read"}},
 *     denormalizationContext={"groups"={"user:write"}}
 * )
 * @ORM\Entity(repositoryClass=UserRepository::class)
 * @ORM\Table(name="`user`")
 * @UniqueEntity(fields={"username"}, message="Ce pseudo est déjà utilisé")
 * @UniqueEntity(fields={"email"}, message="Cette adresse email est déjà utilisé")
 * @ApiFilter(SearchFilter::class, properties={"username": "exact"})
 */
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=180, unique=true)
     * @Groups({"user:read", "user:write", "comment:read", "article:read", "benchmark:item:get"})
     * @Assert\NotBlank()
     */
    private $username;

    /**
     * @ORM\Column(type="string", length=255, unique=true)
     * @Groups({"user:read", "user:write"})
     * @Assert\NotBlank()
     * @Assert\Email()
     */
    private $email;

    /**
     * @ORM\Column(type="json")
     */
    private $roles = [];

    /**
     * @var string The hashed password
     * @ORM\Column(type="string")
     * @Assert\Length(min=8,minMessage="Votre mot de passe doit faire {{ limit }} caracteres minimum")
     * @Groups({"user:write"})
     */
    private $password;

    /**
     * @ORM\ManyToMany(targetEntity=BlogArticle::class, mappedBy="author")
     * @Groups({"user:read"})
     */
    private $blogArticles;

    /**
     * @ORM\OneToMany(targetEntity=BlogArticleComment::class, mappedBy="author")
     * @Groups({"user:read"})
     */
    private $blogArticleComments;

    /**
     * @ORM\Column(type="boolean")
     */
    private $isVerified = false;

    /**
     * @ORM\OneToMany(targetEntity=Benchmark::class, mappedBy="user")
     * @Groups({"user:read"})
     */
    private $benchmarks;

    /**
     * @ORM\Column(type="text", nullable=true)
     * @Groups({"user:read", "user:write", "benchmark:item:get"})
     */
    private $biography;

    /**
     * @ORM\Column(type="string", length=255)
     * @Groups({"user:read", "benchmark:item:get", "comment:read", "article:read"})
     */
    private $avatarUrl;

    /**
     * @ORM\Column(type="datetime")
     */
    private $createdAt;

    /**
     * @ORM\Column(type="datetime")
     */
    private $updatedAt;

    /**
     * @ORM\Column(type="datetime")
     */
    private $lastConnexionAt;

    public function __toString()
    {
        return $this->username;
    }

    public function __construct()
    {
        $this->blogArticles = new ArrayCollection();
        $this->blogArticleComments = new ArrayCollection();
        $this->benchmarks = new ArrayCollection();
        $this->biography = "Un utilisateur dont on ne sait rien";

        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
        $this->lastConnexionAt = new \DateTime();
    }


    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @deprecated since Symfony 5.3, use getUserIdentifier instead
     */
    public function getUsername(): string
    {
        return (string) $this->username;
    }

    public function setUsername(string $username): self
    {
        $this->username = $username;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->username;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    public function setRoles(array $roles): self
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Returning a salt is only needed, if you are not using a modern
     * hashing algorithm (e.g. bcrypt or sodium) in your security.yaml.
     *
     * @see UserInterface
     */
    public function getSalt(): ?string
    {
        return null;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials()
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    /**
     * @return Collection<int, BlogArticle>
     */
    public function getBlogArticles(): Collection
    {
        return $this->blogArticles;
    }

    public function addBlogArticle(BlogArticle $blogArticle): self
    {
        if (!$this->blogArticles->contains($blogArticle)) {
            $this->blogArticles[] = $blogArticle;
            $blogArticle->addAuthor($this);
        }

        return $this;
    }

    public function removeBlogArticle(BlogArticle $blogArticle): self
    {
        if ($this->blogArticles->removeElement($blogArticle)) {
            $blogArticle->removeAuthor($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, BlogArticleComment>
     */
    public function getBlogArticleComments(): Collection
    {
        return $this->blogArticleComments;
    }

    public function addBlogArticleComment(BlogArticleComment $blogArticleComment): self
    {
        if (!$this->blogArticleComments->contains($blogArticleComment)) {
            $this->blogArticleComments[] = $blogArticleComment;
            $blogArticleComment->setAuthor($this);
        }

        return $this;
    }

    public function removeBlogArticleComment(BlogArticleComment $blogArticleComment): self
    {
        if ($this->blogArticleComments->removeElement($blogArticleComment)) {
            // set the owning side to null (unless already changed)
            if ($blogArticleComment->getAuthor() === $this) {
                $blogArticleComment->setAuthor(null);
            }
        }

        return $this;
    }

    public function isVerified(): bool
    {
        return $this->isVerified;
    }

    public function setIsVerified(bool $isVerified): self
    {
        $this->isVerified = $isVerified;

        return $this;
    }

    /**
     * @return Collection<int, Benchmark>
     */
    public function getBenchmarks(): Collection
    {
        return $this->benchmarks;
    }

    /**
     * @return int
     * @Groups({"user:read", "benchmark:item:get"})
     */
    public function getBenchmarksNumber(): int
    {
        return count($this->benchmarks);
    }

    public function addBenchmark(Benchmark $benchmark): self
    {
        if (!$this->benchmarks->contains($benchmark)) {
            $this->benchmarks[] = $benchmark;
            $benchmark->setUser($this);
        }

        return $this;
    }

    public function removeBenchmark(Benchmark $benchmark): self
    {
        if ($this->benchmarks->removeElement($benchmark)) {
            // set the owning side to null (unless already changed)
            if ($benchmark->getUser() === $this) {
                $benchmark->setUser(null);
            }
        }

        return $this;
    }

    public function getBiography(): ?string
    {
        return $this->biography;
    }

    public function getTextBiography(string $biography): self
    {
        $this->biography = nl2br($biography);

        return $this;
    }

    public function setBiography(?string $biography): self
    {
        $this->biography = $biography;

        return $this;
    }

    public function getAvatarUrl(): ?string
    {
        return $this->avatarUrl;
    }

    public function setAvatarUrl(?string $avatarUrl): self
    {
        $this->avatarUrl = $avatarUrl;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    /**
     * @return string
     * @Groups({"user:item:get", "benchmark:item:get"})
     */
    public function getCreatedAtAgo(): string
    {
        return Carbon::instance($this->getCreatedAt())->diffForHumans();
    }

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    /**
     * @return string
     * @Groups({"user:item:get"})
     */
    public function getUpdatedAtAgo(): string
    {
        return Carbon::instance($this->getUpdatedAt())->diffForHumans();
    }

    public function getLastConnexionAt(): ?\DateTimeInterface
    {
        return $this->lastConnexionAt;
    }

    /**
     * @return string
     * @Groups({"user:item:get"})
     */
    public function getLastConnexionAtAgo(): string
    {
        return Carbon::instance($this->getLastConnexionAt())->diffForHumans();
    }
}
