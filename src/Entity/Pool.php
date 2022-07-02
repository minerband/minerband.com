<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiFilter;
use ApiPlatform\Core\Annotation\ApiResource;
use App\Repository\PoolRepository;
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
 *               "normalization_context"={"groups"={"pool:read", "pool:item:get"}}
 *          }
 *     },
 *     normalizationContext={"groups"={"pool:read"}},
 * )
 * @ORM\Entity(repositoryClass=PoolRepository::class)
 * @ApiFilter(SearchFilter::class, properties={"name": "partial", "slug": "exact", "coin.slug": "exact"})
 */
class Pool
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     * @Groups({"coin:read", "benchmark:read", "pool:read"})
     */
    private $name;

    /**
     * @ORM\Column(type="datetime")
     * @Groups({"coin:read", "pool:read"})
     */
    private $foundedAt;

    /**
     * @ORM\ManyToMany(targetEntity=Coin::class, inversedBy="pools")
     * @Groups({"pool:item:get"})
     */
    private $coin;

    /**
     * @ORM\OneToMany(targetEntity=Benchmark::class, mappedBy="pool", orphanRemoval=true)
     * @Groups({"pool:item:get"})
     */
    private $benchmarks;

    /**
     * @ORM\Column(type="string", length=255)
     * @Groups({"pool:read", "coin:read"})
     */
    private $slug;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Groups("pool:read")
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
        $this->coin = new ArrayCollection();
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

    public function getFoundedAt(): ?\DateTimeInterface
    {
        return $this->foundedAt;
    }

    public function setFoundedAt(\DateTimeInterface $foundedAt): self
    {
        $this->foundedAt = $foundedAt;

        return $this;
    }

    /**
     * @return Collection<int, Coin>
     */
    public function getCoin(): Collection
    {
        return $this->coin;
    }

    /**
     * @return int
     * @Groups({"pool:read"})
     */
    public function getCoinNumber(): int
    {
        return count($this->coin);
    }

    public function addCoin(Coin $coin): self
    {
        if (!$this->coin->contains($coin)) {
            $this->coin[] = $coin;
        }

        return $this;
    }

    public function removeCoin(Coin $coin): self
    {
        $this->coin->removeElement($coin);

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
     * @Groups({"coin:item:get", "pool:item:get"})
     */
    public function getBenchmarksNumber(): int
    {
        return count($this->benchmarks);
    }

    public function addBenchmark(Benchmark $benchmark): self
    {
        if (!$this->benchmarks->contains($benchmark)) {
            $this->benchmarks[] = $benchmark;
            $benchmark->setPool($this);
        }

        return $this;
    }

    public function removeBenchmark(Benchmark $benchmark): self
    {
        if ($this->benchmarks->removeElement($benchmark)) {
            // set the owning side to null (unless already changed)
            if ($benchmark->getPool() === $this) {
                $benchmark->setPool(null);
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
