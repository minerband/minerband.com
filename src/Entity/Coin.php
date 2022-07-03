<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiFilter;
use ApiPlatform\Core\Annotation\ApiResource;
use App\Repository\CoinRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use ApiPlatform\Core\Bridge\Doctrine\Orm\Filter\SearchFilter;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

/**
 * @Vich\Uploadable()
 * @ApiResource(
 *     collectionOperations={"get"},
 *     itemOperations={
 *          "get"={
 *               "normalization_context"={"groups"={"coin:read", "coin:item:get"}}
 *          }
 *     },
 *     normalizationContext={"groups"={"coin:read"}},
 * )
 * @ORM\Entity(repositoryClass=CoinRepository::class)
 * @ApiFilter(SearchFilter::class, properties={"name": "partial", "slug": "exact"})
 */
class Coin
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     * @Groups({"pool:item:get", "coin:read", "benchmark:read", "algorithm:read"})
     */
    private $name;

    /**
     * @ORM\ManyToMany(targetEntity=Algorithm::class, inversedBy="coins")
     * @Groups({"pool:item:get", "coin:read", "benchmark:read"})
     */
    private $algorithm;

    /**
     * @ORM\ManyToMany(targetEntity=Pool::class, mappedBy="coin")
     * @Groups({"coin:read"})
     */
    private $pools;

    /**
     * @ORM\OneToMany(targetEntity=Benchmark::class, mappedBy="coin")
     */
    private $benchmarks;

    /**
     * @ORM\Column(type="string", length=255)
     * @Groups({"coin:read", "algorithm:read", "pool:read"})
     */
    private $slug;

    /**
     * @ORM\Column(type="float", nullable=true)
     * @Groups("coin:read")
     */
    private $eurByHash;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Groups("coin:read")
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
        $this->algorithm = new ArrayCollection();
        $this->pools = new ArrayCollection();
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

    /**
     * @return Collection<int, Algorithm>
     */
    public function getAlgorithm(): Collection
    {
        return $this->algorithm;
    }

    public function addAlgorithm(Algorithm $algorithm): self
    {
        if (!$this->algorithm->contains($algorithm)) {
            $this->algorithm[] = $algorithm;
        }

        return $this;
    }

    public function removeAlgorithm(Algorithm $algorithm): self
    {
        $this->algorithm->removeElement($algorithm);

        return $this;
    }

    /**
     * @return Collection<int, Pool>
     */
    public function getPools(): Collection
    {
        return $this->pools;
    }

    /**
     * @return int
     * @Groups({"pool:item:get", "coin:read", "algorithm:read"})
     */
    public function getPoolsNumber(): int
    {
        return count($this->pools);
    }

    public function addPool(Pool $pool): self
    {
        if (!$this->pools->contains($pool)) {
            $this->pools[] = $pool;
            $pool->addCoin($this);
        }

        return $this;
    }

    public function removePool(Pool $pool): self
    {
        if ($this->pools->removeElement($pool)) {
            $pool->removeCoin($this);
        }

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
     * @Groups({"pool:item:get", "coin:read", "algorithm:read"})
     */
    public function getBenchmarksNumber(): int
    {
        return count($this->benchmarks);
    }

    public function addBenchmark(Benchmark $benchmark): self
    {
        if (!$this->benchmarks->contains($benchmark)) {
            $this->benchmarks[] = $benchmark;
            $benchmark->setCoin($this);
        }

        return $this;
    }

    public function removeBenchmark(Benchmark $benchmark): self
    {
        if ($this->benchmarks->removeElement($benchmark)) {
            // set the owning side to null (unless already changed)
            if ($benchmark->getCoin() === $this) {
                $benchmark->setCoin(null);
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

    public function getEurByHash(): ?float
    {
        return $this->eurByHash;
    }

    public function setEurByHash(?float $eurByHash): self
    {
        $this->eurByHash = $eurByHash;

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
