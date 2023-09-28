<?php

namespace App\Entity;

use App\Repository\ChipsetRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[Vich\Uploadable]
#[ORM\Entity(repositoryClass: ChipsetRepository::class)]
class Chipset
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $productedAt = null;

    #[ORM\Column(length: 255)]
    private ?string $slug = null;

    #[ORM\ManyToOne(inversedBy: 'chipsets')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Constructor $constructor = null;

    #[ORM\OneToMany(mappedBy: 'chipset', targetEntity: Component::class)]
    private Collection $components;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private $imageName;

    #[Assert\File(maxSize: '1024k', mimeTypes: ['image/jpeg', 'image/png', 'image/webp', 'image/avif'])]
    #[Vich\UploadableField(mapping: "chipsets", fileNameProperty: "imageName")]
    private $imageFile;

    public function __toString()
    {
        return $this->name;
    }

    public function __construct()
    {
        $this->components = new ArrayCollection();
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

    public function getProductedAt(): ?\DateTimeImmutable
    {
        return $this->productedAt;
    }

    public function setProductedAt(\DateTimeImmutable $productedAt): static
    {
        $this->productedAt = $productedAt;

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

    public function getConstructor(): ?Constructor
    {
        return $this->constructor;
    }

    public function setConstructor(?Constructor $constructor): static
    {
        $this->constructor = $constructor;

        return $this;
    }

    /**
     * @return Collection<int, Component>
     */
    public function getComponents(): Collection
    {
        return $this->components;
    }

    public function addComponent(Component $component): static
    {
        if (!$this->components->contains($component)) {
            $this->components->add($component);
            $component->setChipset($this);
        }

        return $this;
    }

    public function removeComponent(Component $component): static
    {
        if ($this->components->removeElement($component)) {
            // set the owning side to null (unless already changed)
            if ($component->getChipset() === $this) {
                $component->setChipset(null);
            }
        }

        return $this;
    }

    public function setImageFile(File $imageFile = null): static
    {
        $this->imageFile = $imageFile;

        return $this;
    }

    public function getImageFile()
    {
        return $this->imageFile;
    }

    public function setImageName($imageName): static
    {
        $this->imageName = $imageName;

        return $this;
    }

    public function getImageName()
    {
        return $this->imageName;
    }
}
