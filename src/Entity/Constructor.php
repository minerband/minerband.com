<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiFilter;
use ApiPlatform\Core\Annotation\ApiResource;
use App\Repository\ConstructorRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Core\Bridge\Doctrine\Orm\Filter\SearchFilter;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

/**
 * @Vich\Uploadable()
 * @ApiResource(
 *     collectionOperations={"get"},
 *     itemOperations={
 *          "get"={
 *               "normalization_context"={"groups"={"constructor:read", "constructor:item:get"}}
 *          }
 *     },
 *     normalizationContext={"groups"={"constructor:read"}},
 * )
 * @ORM\Entity(repositoryClass=ConstructorRepository::class)
 * @UniqueEntity(fields={"name"}, message="Ce constructeur est déjà répertiorié")
 * @ApiFilter(SearchFilter::class, properties={"name": "partial", "slug": "exact"})
 */
class Constructor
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
     * @Groups({"constructor:read", "chip:read", "component:read"})
     */
    private $name;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Groups({"constructor:read"})
     */
    private $description;

    /**
     * @ORM\OneToMany(targetEntity=Chip::class, mappedBy="constructor")
     * @Groups({"constructor:read"})
     */
    private $chips;

    /**
     * @ORM\Column(type="string", length=255)
     * @Groups({"constructor:read", "chip:read"})
     */
    private $slug;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Groups("constructor:read")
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
        $this->chips = new ArrayCollection();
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return Collection<int, Chip>
     */
    public function getChips(): Collection
    {
        return $this->chips;
    }

    /**
     * @return int
     * @Groups({"constructor:read"})
     */
    public function getChipsNumber(): int
    {
        return count($this->chips);
    }

    public function addChip(Chip $chip): self
    {
        if (!$this->chips->contains($chip)) {
            $this->chips[] = $chip;
            $chip->setConstructor($this);
        }

        return $this;
    }

    public function removeChip(Chip $chip): self
    {
        if ($this->chips->removeElement($chip)) {
            // set the owning side to null (unless already changed)
            if ($chip->getConstructor() === $this) {
                $chip->setConstructor(null);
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
