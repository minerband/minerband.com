<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post as ApiPost;
use App\Repository\CoinRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[Vich\Uploadable]
#[ORM\Entity(repositoryClass: CoinRepository::class)]
#[ApiPost(denormalizationContext: ['groups' => ['coin.write']])]
class Coin
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups('coin.write')]
    private ?string $name = null;

    #[ORM\Column(length: 255, unique: true)]
    #[Groups('coin.write')]
    private ?string $slug = null;

    #[ORM\Column(nullable: true)]
    private ?float $usdPerHash = null;

    #[ORM\OneToMany(mappedBy: 'coin', targetEntity: Benchmark::class, cascade: ['persist'], orphanRemoval: true)]
    private Collection $benchmarks;

    #[ORM\ManyToMany(targetEntity: Algorithm::class, inversedBy: 'coins', cascade: ['persist'])]
    #[Groups('coin.write')]
    private Collection $algorithms;

    #[ORM\ManyToMany(targetEntity: Pool::class, mappedBy: 'coins')]
    private Collection $pools;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private $logoName;

    #[Assert\File(maxSize: '1024k', mimeTypes: ['image/jpeg', 'image/png', 'image/webp', 'image/avif'])]
    #[Vich\UploadableField(mapping: "coins", fileNameProperty: "logoName")]
    #[Groups('coin.write')]
    private $logoFile;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    public function __toString()
    {
        return $this->name;
    }

    public function __construct()
    {
        $this->benchmarks = new ArrayCollection();
        $this->algorithms = new ArrayCollection();
        $this->pools = new ArrayCollection();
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

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

    public function getUsdPerHash(): ?float
    {
        return $this->usdPerHash;
    }

    public function setUsdPerHash(?float $usdPerHash): static
    {
        $this->usdPerHash = $usdPerHash;

        return $this;
    }

    /**
     * @return Collection<int, Benchmark>
     */
    public function getBenchmarks(): Collection
    {
        return $this->benchmarks;
    }

    public function getBenchmarksCount(): int
    {
        return $this->benchmarks->count();
    }

    public function addBenchmark(Benchmark $benchmark): static
    {
        if (!$this->benchmarks->contains($benchmark)) {
            $this->benchmarks->add($benchmark);
            $benchmark->setCoin($this);
        }

        return $this;
    }

    public function removeBenchmark(Benchmark $benchmark): static
    {
        if ($this->benchmarks->removeElement($benchmark)) {
            // set the owning side to null (unless already changed)
            if ($benchmark->getCoin() === $this) {
                $benchmark->setCoin(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Algorithm>
     */
    public function getAlgorithms(): Collection
    {
        return $this->algorithms;
    }

    public function getAlgorithmsCount(): int
    {
        return $this->algorithms->count();
    }

    public function addAlgorithm(Algorithm $algorithm): static
    {
        if (!$this->algorithms->contains($algorithm)) {
            $this->algorithms->add($algorithm);
        }

        return $this;
    }

    public function removeAlgorithm(Algorithm $algorithm): static
    {
        $this->algorithms->removeElement($algorithm);

        return $this;
    }

    /**
     * @return Collection<int, Pool>
     */
    public function getPools(): Collection
    {
        return $this->pools;
    }

    public function getPoolsCount(): int
    {
        return $this->pools->count();
    }

    public function addPool(Pool $pool): static
    {
        if (!$this->pools->contains($pool)) {
            $this->pools->add($pool);
            $pool->addCoin($this);
        }

        return $this;
    }

    public function removePool(Pool $pool): static
    {
        if ($this->pools->removeElement($pool)) {
            $pool->removeCoin($this);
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

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }
}
