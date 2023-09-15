<?php

namespace App\Entity;

use App\Repository\ConstructorRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[Vich\Uploadable]
#[ORM\Entity(repositoryClass: ConstructorRepository::class)]
class Constructor
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $slug = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\OneToMany(mappedBy: 'constructor', targetEntity: Chip::class)]
    private Collection $chips;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private $logoName;

    #[Assert\File(maxSize: '1024k', mimeTypes: ['image/jpeg', 'image/png', 'image/webp', 'image/avif'])]
    #[Vich\UploadableField(mapping: "constructors", fileNameProperty: "logoName")]
    private $logoFile;

    public function __toString()
    {
        return $this->name;
    }

    public function __construct()
    {
        $this->chips = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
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

    public function addChip(Chip $chip): static
    {
        if (!$this->chips->contains($chip)) {
            $this->chips->add($chip);
            $chip->setConstructor($this);
        }

        return $this;
    }

    public function removeChip(Chip $chip): static
    {
        if ($this->chips->removeElement($chip)) {
            // set the owning side to null (unless already changed)
            if ($chip->getConstructor() === $this) {
                $chip->setConstructor(null);
            }
        }

        return $this;
    }

    public function setLogoFile(File $logoFile = null): static
    {
        $this->logoFile = $logoFile;

        return $this;
    }

    public function getLogoFile()
    {
        return $this->logoFile;
    }

    public function setLogoName($logoName): static
    {
        $this->logoName = $logoName;

        return $this;
    }

    public function getLogoName()
    {
        return $this->logoName;
    }
}
