<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiFilter;
use ApiPlatform\Core\Annotation\ApiResource;
use ApiPlatform\Core\Bridge\Doctrine\Orm\Filter\SearchFilter;
use App\Repository\ComponentRepository;
use Carbon\Carbon;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

/**
 * @Vich\Uploadable()
 * @ApiResource(
 *     collectionOperations={"get"},
 *     itemOperations={
 *          "get"={
 *               "normalization_context"={"groups"={"component:read", "component:read"}}
 *          }
 *     },
 *     normalizationContext={"groups"={"component:read"}},
 *     attributes={
 *          "order"={"productedAt": "DESC"}
 *     },
 * )
 * @ORM\Entity(repositoryClass=ComponentRepository::class)
 * @ApiFilter(SearchFilter::class, properties={"brand.slug": "partial", "name": "partial", "slug": "exact", "chip.slug": "exact"})
 */
class Component
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     * @Groups({"user:item:get", "chip:item:get", "component:read", "benchmark:read", "brand:item:get", "constructor:item:get"})
     */
    private $name;

    /**
     * @ORM\Column(type="datetime")
     * @Groups({"chip:item:get", "component:read", "brand:item:get", "constructor:item:get"})
     */
    private $productedAt;

    /**
     * @ORM\ManyToOne(targetEntity=Brand::class, inversedBy="components")
     * @ORM\JoinColumn(nullable=false)
     * @Groups({"user:item:get", "component:read"})
     * @Assert\Valid()
     * @Assert\NotBlank()
     */
    private $brand;

    /**
     * @ORM\ManyToOne(targetEntity=Chip::class, inversedBy="components")
     * @ORM\JoinColumn(nullable=false)
     * @Groups({"user:item:get", "pool:item:get", "coin:item:get", "component:read", "benchmark:read", "brand:item:get"})
     * @Assert\Valid()
     * @Assert\NotBlank()
     */
    private $chip;

    /**
     * @ORM\Column(type="integer", nullable=true)
     * @Groups({"component:read"})
     */
    private $freqOc;

    /**
     * @ORM\Column(type="integer", nullable=true)
     * @Groups({"component:read"})
     */
    private $freqBase;

    /**
     * @ORM\Column(type="integer", nullable=true)
     * @Groups({"component:read"})
     */
    private $bandwidth;

    /**
     * @ORM\Column(type="integer", nullable=true)
     * @Groups({"component:read"})
     */
    private $memoryInterface;

    /**
     * @ORM\Column(type="integer", nullable=true)
     * @Groups({"component:read"})
     */
    private $power;

    /**
     * @ORM\ManyToMany(targetEntity=Benchmark::class, mappedBy="component")
     */
    private $benchmarks;

    /**
     * @ORM\Column(type="integer", nullable=true)
     * @Groups({"chip:item:get", "component:read", "component:read", "brand:item:get", "constructor:item:get"})
     */
    private $price;

    /**
     * @ORM\Column(type="string", length=255)
     * @Groups({"component:read", "benchmark:read"})
     */
    private $slug;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Groups({"component:read", "benchmark:read"})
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
        $this->benchmarks = new ArrayCollection();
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

    public function getProductedAt(): ?\DateTimeInterface
    {
        return $this->productedAt;
    }

    /**
     * @return string
     * @Groups({"component:read"})
     */
    public function getProductedAtAgo(): string
    {
        return Carbon::instance($this->getProductedAt())->diffForHumans();
    }

    public function setProductedAt(\DateTimeInterface $productedAt): self
    {
        $this->productedAt = $productedAt;

        return $this;
    }

    public function getBrand(): ?Brand
    {
        return $this->brand;
    }

    public function setBrand(Brand $brand): self
    {
        $this->brand = $brand;

        return $this;
    }

    public function getChip(): ?Chip
    {
        return $this->chip;
    }

    public function setChip(?Chip $chip): self
    {
        $this->chip = $chip;

        return $this;
    }

    public function getFreqOc(): ?int
    {
        return $this->freqOc;
    }

    public function setFreqOc(int $freqOc): self
    {
        $this->freqOc = $freqOc;

        return $this;
    }

    public function getFreqBase(): ?int
    {
        return $this->freqBase;
    }

    public function setFreqBase(?int $freqBase): self
    {
        $this->freqBase = $freqBase;

        return $this;
    }

    public function getBandwidth(): ?int
    {
        return $this->bandwidth;
    }

    public function setBandwidth(int $bandwidth): self
    {
        $this->bandwidth = $bandwidth;

        return $this;
    }

    public function getMemoryInterface(): ?int
    {
        return $this->memoryInterface;
    }

    public function setMemoryInterface(?int $memoryInterface): self
    {
        $this->memoryInterface = $memoryInterface;

        return $this;
    }

    public function getPower(): ?int
    {
        return $this->power;
    }

    public function setPower(?int $power): self
    {
        $this->power = $power;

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
     * @Groups({"component:read"})
     */
    public function getBenchmarksNumber(): int
    {
        return count($this->benchmarks);
    }

    public function addBenchmark(Benchmark $benchmark): self
    {
        if (!$this->benchmarks->contains($benchmark)) {
            $this->benchmarks[] = $benchmark;
            $benchmark->addComponent($this);
        }

        return $this;
    }

    public function removeBenchmark(Benchmark $benchmark): self
    {
        if ($this->benchmarks->removeElement($benchmark)) {
            $benchmark->removeComponent($this);
        }

        return $this;
    }

    public function getPrice(): ?int
    {
        return $this->price;
    }

    public function setPrice(?int $price): self
    {
        $this->price = $price;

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
