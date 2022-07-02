<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiFilter;
use ApiPlatform\Core\Annotation\ApiResource;
use App\Repository\BlogArticleRepository;
use Carbon\Carbon;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Core\Bridge\Doctrine\Orm\Filter\SearchFilter;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Serializer\Annotation\SerializedName;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

/**
 * @Vich\Uploadable()
 * @ApiResource(
 *     collectionOperations={"get"},
 *     itemOperations={
 *          "get"={
 *               "normalization_context"={"groups"={"article:read", "article:item:get"}}
 *          }
 *     },
 *     normalizationContext={"groups"={"article:read"}},
 *     shortName="articles",
 *     attributes={
 *          "pagination_items_per_page"=12,
 *          "order"={"createdAt": "DESC"}
 *     }
 * )
 * @ORM\Entity(repositoryClass=BlogArticleRepository::class)
 * @ApiFilter(SearchFilter::class, properties={"title": "partial", "slug": "exact"})
 */
class BlogArticle
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     * @Groups({"article:read"})
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     * @Groups({"article:read", "comment:read", "user:item:get"})
     * @Assert\NotBlank()
     */
    private $title;

    /**
     * @ORM\Column(type="string", length=255)
     * @Groups({"article:read"})
     * @Assert\NotBlank()
     */
    private $content;

    /**
     * @ORM\ManyToMany(targetEntity=BlogCategory::class, inversedBy="blogArticles")
     * @Groups({"article:read", "user:item:get"})
     */
    private $category;

    /**
     * @ORM\ManyToMany(targetEntity=User::class, inversedBy="blogArticles")
     * @ORM\JoinColumn(nullable=false)
     * @Groups({"article:read"})
     * @Assert\NotBlank()
     */
    private $author;

    /**
     * @ORM\Column(type="datetime")
     * @Groups({"article:read"})
     */
    private $createdAt;

    /**
     * @ORM\Column(type="datetime")
     */
    private $updatedAt;

    /**
     * @ORM\OneToMany(targetEntity=BlogArticleComment::class, mappedBy="blogArticle")
     * @Groups({"article:read"})
     */
    private $blogArticleComments;

    /**
     * @ORM\ManyToOne(targetEntity=BlogArticleStatus::class)
     * @ORM\JoinColumn(nullable=false)
     * @Groups({"article:read"})
     * @Assert\NotBlank()
     */
    private $status;

    /**
     * @ORM\Column(type="string", length=255)
     * @Groups("article:read")
     */
    private $slug;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Groups("article:read")
     */
    private $imageName;

    /**
     * @var mixed
     * @Assert\File(
     *     maxSize = "8192k",
     *     mimeTypes = {"image/jpeg", "image/png"}
     * )
     * @Vich\UploadableField(mapping="articles", fileNameProperty="imageName")
     */
    private $imageFile;

    public function __toString()
    {
        return $this->title;
    }

    public function __construct()
    {
        $this->author = new ArrayCollection();
        $this->category = new ArrayCollection();
        $this->blogArticleComments = new ArrayCollection();

        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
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

    /**
     * @param string $content
     * @return $this
     * @SerializedName("content")
     * @Groups("article:item:get")
     */
    public function getTextContent(string $content): self
    {
        $this->content = nl2br($content);

        return $this;
    }

    /**
     * @return string|null
     * @Groups({"article:read", "user:item:get"})
     */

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

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    /**
     * @return string
     * @Groups({"article:item:get", "user:item:get"})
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
     * @Groups({"article:item:get"})
     */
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

    public function getStatus(): ?BlogArticleStatus
    {
        return $this->status;
    }

    public function setStatus(?BlogArticleStatus $status): self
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
    public function getImageFile()
    {
        return $this->imageFile;
    }

    /**
     * Set the value of imageFile
     *
     * @param  mixed  $imageFile
     *
     * @return  self
     */
    public function setImageFile($imageFile)
    {
        $this->imageFile = $imageFile;

        if ($imageFile){
            $this->updatedAt = new \DateTime();
        }
        return $this;
    }
}
