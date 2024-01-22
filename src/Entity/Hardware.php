<?php

namespace App\Entity;

use App\Repository\HardwareRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[Vich\Uploadable]
#[ORM\Entity(repositoryClass: HardwareRepository::class)]
class Hardware
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $productedAt = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $slug = null;

    #[ORM\Column(nullable: true)]
    private ?int $freqOc = null;

    #[ORM\Column(nullable: true)]
    private ?int $freqBase = null;

    #[ORM\Column(nullable: true)]
    private ?float $bandwidth = null;

    #[ORM\Column(nullable: true)]
    private ?int $memoryInterface = null;

    #[ORM\Column(nullable: true)]
    private ?int $power = null;

    #[ORM\Column(nullable: true)]
    private ?float $priceUSD = null;

    #[ORM\ManyToOne(inversedBy: 'hardwares')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Brand $brand = null;

    #[ORM\ManyToOne(inversedBy: 'hardwares')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Chipset $chipset = null;

    #[ORM\ManyToMany(targetEntity: Benchmark::class, inversedBy: 'hardwares')]
    #[ORM\OrderBy(['createdAt' => 'DESC'])]
    private Collection $benchmarks;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private $imageName;

    #[Assert\File(maxSize: '1024k', mimeTypes: ['image/jpeg', 'image/png', 'image/webp', 'image/avif'])]
    #[Vich\UploadableField(mapping: "hardware", fileNameProperty: "imageName")]
    private $imageFile;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    public function __toString()
    {
        return $this->name;
    }

    public function __construct()
    {
        $this->benchmarks = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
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

    public function setSlug(string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

    public function getFreqOc(): ?int
    {
        return $this->freqOc;
    }

    public function setFreqOc(?int $freqOc): static
    {
        $this->freqOc = $freqOc;

        return $this;
    }

    public function getFreqBase(): ?int
    {
        return $this->freqBase;
    }

    public function setFreqBase(?int $freqBase): static
    {
        $this->freqBase = $freqBase;

        return $this;
    }

    public function getBandwidth(): ?float
    {
        return $this->bandwidth;
    }

    public function setBandwidth(?float $bandwidth): static
    {
        $this->bandwidth = $bandwidth;

        return $this;
    }

    public function getMemoryInterface(): ?int
    {
        return $this->memoryInterface;
    }

    public function setMemoryInterface(?int $memoryInterface): static
    {
        $this->memoryInterface = $memoryInterface;

        return $this;
    }

    public function getPower(): ?int
    {
        return $this->power;
    }

    public function setPower(?int $power): static
    {
        $this->power = $power;

        return $this;
    }

    public function getPriceUSD(): ?float
    {
        return $this->priceUSD;
    }

    public function setPriceUSD(?float $priceUSD): static
    {
        $this->priceUSD = $priceUSD;

        return $this;
    }

    public function getBrand(): ?Brand
    {
        return $this->brand;
    }

    public function setBrand(?Brand $brand): static
    {
        $this->brand = $brand;

        return $this;
    }

    public function getChipset(): ?Chipset
    {
        return $this->chipset;
    }

    public function setChipset(?Chipset $chipset): static
    {
        $this->chipset = $chipset;

        return $this;
    }

    /**
     * @return Collection<int, Benchmark>
     */
    public function getBenchmarks(): Collection
    {
        return $this->benchmarks;
    }

    public function addBenchmark(Benchmark $benchmark): static
    {
        if (!$this->benchmarks->contains($benchmark)) {
            $this->benchmarks->add($benchmark);
        }

        return $this;
    }

    public function removeBenchmark(Benchmark $benchmark): static
    {
        $this->benchmarks->removeElement($benchmark);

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

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getScore(): ?int
    {
        $freqBaseWeight = 0.15;
        $freqOCWeight = 0.15;
        $bandwidthWeight = 25;
        $memoryInterfaceWeight = 1;
        $powerWeight = 0.2;
        $priceWeight = 0.15;

        return round((
                ($this->freqBase * $freqBaseWeight) +
                ($this->freqOc * $freqOCWeight) +
                ($this->bandwidth * $bandwidthWeight) +
                ($this->memoryInterface * $memoryInterfaceWeight) -
                ($this->power * $powerWeight) -
                ($this->priceUSD * $priceWeight)
            ) * 0.1);
    }
}
