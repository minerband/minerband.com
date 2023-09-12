<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiFilter;
use ApiPlatform\Core\Annotation\ApiResource;
use App\Repository\PostRepository;
use App\Services\Status;
use Carbon\Carbon;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Core\Bridge\Doctrine\Orm\Filter\SearchFilter;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Serializer\Annotation\SerializedName;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[Vich\Uploadable]
#[ORM\Entity(repositoryClass: PostRepository::class)]
#[UniqueEntity(fields: ['slug'], message: "Cet article existe déjà")]
class Post
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id;

    #[ORM\Column(type: "string", length: 255)]
    #[Assert\NotBlank]
    private ?string $title;

    #[ORM\Column(type: "text")]
    #[Assert\NotBlank]
    private ?string $content;

    #[ORM\ManyToMany(targetEntity: BlogCategory::class, inversedBy: "blogArticles")]
    private ArrayCollection $category;

    #[ORM\ManyToMany(targetEntity: User::class, inversedBy: "blogArticles")]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank]
    private ?ArrayCollection $author;

    #[ORM\Column(type: "datetime_immutable")]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: "datetime_immutable")]
    private \DateTimeImmutable $updatedAt;

    #[ORM\OneToMany(mappedBy: "blogArticle", targetEntity: BlogArticleComment::class)]
    private ArrayCollection $blogArticleComments;

    #[ORM\Column(type: "string", length: 255)]
    #[Assert\NotBlank]
    private string $status;

    #[ORM\Column(type: "string", length: 255, unique: true)]
    private ?string $slug;

    #[ORM\Column(type: "string", length: 255, unique: true)]
    private ?string $imageName;

    #[Assert\File(maxSize: "8192k", mimeTypes: ['image/jpeg', 'image/png', 'image/webp', 'image/avif'])]
    #[Vich\UploadableField(mapping: "articles", fileNameProperty: "imageName")]
    private mixed $imageFile;

    public function __toString()
    {
        return $this->title;
    }

    public function __construct()
    {
        $this->author = new ArrayCollection();
        $this->category = new ArrayCollection();
        $this->blogArticleComments = new ArrayCollection();
        $this->status = Status::STATUS_PENDING;

        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function getTextContent(string $content): self
    {
        $this->content = nl2br($content);

        return $this;
    }

    public function getShortContent(): ?string
    {
        if (strlen($this->content) < 40) {
            return $this->content;
        }

        return substr($this->content, 0, 40) . '...';
    }

    public function setContent(string $content): self
    {
        $this->content = $content;

        return $this;
    }

    /**
     * @return Collection<int, BlogCategory>
     */
    public function getCategory(): Collection
    {
        return $this->category;
    }

    public function addCategory(BlogCategory $category): self
    {
        if (!$this->category->contains($category)) {
            $this->category[] = $category;
        }

        return $this;
    }

    public function removeCategory(BlogCategory $category): self
    {
        $this->category->removeElement($category);

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getAuthor(): ?Collection
    {
        return $this->author;
    }

    public function addAuthor(User $author): self
    {
        if (!$this->author->contains($author)) {
            $this->author[] = $author;
        }

        return $this;
    }

    public function removeAuthor(User $author): self
    {
        $this->author->removeElement($author);

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getCreatedAtAgo(): string
    {
        return Carbon::instance($this->getCreatedAt())->diffForHumans();
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getUpdatedAtAgo(): string
    {
        return Carbon::instance($this->getUpdatedAt())->diffForHumans();
    }

    public function getImageName(): ?string
    {
        return $this->imageName;
    }

    public function setImageName(string $imageName): self
    {
        $this->imageName = $imageName;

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
            $blogArticleComment->setBlogArticle($this);
        }

        return $this;
    }

    public function removeBlogArticleComment(BlogArticleComment $blogArticleComment): self
    {
        if ($this->blogArticleComments->removeElement($blogArticleComment)) {
            // set the owning side to null (unless already changed)
            if ($blogArticleComment->getBlogArticle() === $this) {
                $blogArticleComment->setBlogArticle(null);
            }
        }

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

    /**
     * Get the value of imageFile
     *
     * @return  mixed
     */
    public function getImageFile(): mixed
    {
        return $this->imageFile;
    }

    /**
     * Set the value of imageFile
     *
     * @param mixed $imageFile
     *
     * @return  self
     */
    public function setImageFile(mixed $imageFile): self
    {
        $this->imageFile = $imageFile;

        if ($imageFile) {
            $this->updatedAt = new \DateTimeImmutable();
        }
        return $this;
    }
}
