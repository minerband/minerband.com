<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiResource;
use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @ApiResource()
 * @ORM\Entity(repositoryClass=UserRepository::class)
 * @ORM\Table(name="`user`")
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
     */
    private $username;

    /**
     * @ORM\Column(type="string", length=255, unique=true)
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
     */
    private $password;

    /**
     * @Assert\IdenticalTo(propertyPath="password", message="Votre password n'est pas identique")
     */
    public $confirmPassword;

    /**
     * @ORM\Column(type="boolean")
     */
    private $isValidate;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $validationCode;

    /**
     * @ORM\Column(type="boolean")
     * Assert\IsTrue(label="Les conditions sont obligatoires"),
     */
    private $hasRgpd;

    /**
     * @ORM\OneToOne(targetEntity=UserProfile::class, cascade={"persist", "remove"})
     */
    private $userProfile;

    /**
     * @ORM\ManyToMany(targetEntity=BlogArticle::class, mappedBy="author")
     */
    private $blogArticles;

    /**
     * @ORM\OneToMany(targetEntity=BlogArticleComment::class, mappedBy="author")
     */
    private $blogArticleComments;

    public function __construct()
    {
        $this->blogArticles = new ArrayCollection();
        $this->blogArticleComments = new ArrayCollection();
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

    public function isIsValidate(): ?bool
    {
        return $this->isValidate;
    }

    public function setIsValidate(bool $isValidate): self
    {
        $this->isValidate = $isValidate;

        return $this;
    }

    public function getValidationCode(): ?string
    {
        return $this->validationCode;
    }

    public function setValidationCode(string $validationCode): self
    {
        $this->validationCode = $validationCode;

        return $this;
    }

    public function isHasRgpd(): ?bool
    {
        return $this->hasRgpd;
    }

    public function setHasRgpd(bool $hasRgpd): self
    {
        $this->hasRgpd = $hasRgpd;

        return $this;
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

    public function getUserProfile(): ?UserProfile
    {
        return $this->userProfile;
    }

    public function setUserProfile(UserProfile $userProfile): self
    {
        // set the owning side of the relation if necessary
        if ($userProfile->getUser() !== $this) {
            $userProfile->setUser($this);
        }

        $this->userProfile = $userProfile;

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
}
