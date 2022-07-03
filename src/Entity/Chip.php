<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiFilter;
use ApiPlatform\Core\Annotation\ApiResource;
use App\Repository\ChipRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Core\Bridge\Doctrine\Orm\Filter\SearchFilter;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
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
 *               "normalization_context"={"groups"={"chip:read", "chip:item:get"}}
 *          }
 *     },
 *     normalizationContext={"groups"={"chip:read"}},
 * )
 * @ORM\Entity(repositoryClass=ChipRepository::class)
 * @UniqueEntity(fields={"name"}, message="Cette puce est déjà répertiorié")
 * @ApiFilter(SearchFilter::class, properties={"name": "partial", "constructor.slug": "partial", "slug": "exact"})
 */
class Chip
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     * @Assert\NotBlank()
     * @Groups({"user:item:get", "pool:item:get", "coin:item:get", "chip:read", "constructor:item:get", "component:read", "benchmark:read", "brand:item:get"})
     */
    private $name;

    /**
     * @ORM\ManyToOne(targetEntity=Constructor::class, inversedBy="chips")
     * @ORM\JoinColumn(nullable=false)
     * @Groups({"chip:read"})
     * @Assert\NotBlank()
     * @Assert\Valid()
     * @SerializedName("constructeur")
     */
    private $constructor;

    /**
     * @ORM\Column(type="datetime")
     * @Groups({"chip:read", "constructor:item:get"})
     */
    private $productedAt;

    /**
     * @ORM\OneToMany(targetEntity=Component::class, mappedBy="chip")
     * @Groups({"chip:item:get", "constructor:item:get"})
     */
    private $components;

    /**
     * @ORM\Column(type="string", length=255)
     * @Groups({"chip:read", "component:read", "benchmark:item:get"})
     */
    private $slug;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Groups({"chip:read"})
     */
    private $imageName;

    /**
     * @var mixed
     * @Assert\File(
     *     maxSize = "8192k",
     *     mimeTypes = {"image/jpeg", "image/png"}
     * )
     * @Vich\UploadableField(mapping="default", fileNameProperty="imageName")
     */
    private $imageFile;


    public function __construct()
    {
        $this->components = new ArrayCollection();
    }

    public function __toString()
    {
        return $this->name;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getConstructor(): ?Constructor
    {
        return $this->constructor;
    }

    public function setConstructor(?Constructor $constructor): self
    {
        $this->constructor = $constructor;

        return $this;
    }

    public function getProductedAt(): ?\DateTimeInterface
    {
        return $this->productedAt;
    }

    public function setProductedAt(\DateTimeInterface $productedAt): self
    {
        $this->productedAt = $productedAt;

        return $this;
    }

    /**
     * @return Collection<int, Component>
     */
    public function getComponents(): Collection
    {
        return $this->components;
    }

    /**
     * @return int
     * @Groups({"chip:read"})
     */
    public function getComponentsNumber(): int
    {
        return count($this->components);
    }

    public function addComponent(Component $component): self
    {
        if (!$this->components->contains($component)) {
            $this->components[] = $component;
            $component->setChip($this);
        }

        return $this;
    }

    public function removeComponent(Component $component): self
    {
        if ($this->components->removeElement($component)) {
            // set the owning side to null (unless already changed)
            if ($component->getChip() === $this) {
                $component->setChip(null);
            }
        }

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

        return $this;
    }
}
