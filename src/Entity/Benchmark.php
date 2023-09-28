<?php

namespace App\Entity;

use App\Repository\BenchmarkRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: BenchmarkRepository::class)]
class Benchmark
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME, unique: true)]
    #[ORM\GeneratedValue(strategy: 'CUSTOM')]
    #[ORM\CustomIdGenerator(class: 'doctrine.uuid_generator')]
    private ?Uuid $id = null;

    #[ORM\Column]
    private ?int $hash = null;

    #[ORM\ManyToOne(inversedBy: 'benchmarks')]
    private ?User $user = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(inversedBy: 'benchmarks')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Coin $coin = null;

    #[ORM\ManyToOne(inversedBy: 'benchmarks')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Pool $pool = null;

    #[ORM\ManyToMany(targetEntity: Hardware::class, mappedBy: 'benchmarks')]
    private Collection $hardwares;

    public function __construct()
    {
        $this->hardwares = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?Uuid
    {
        return $this->id;
    }

    public function getHash(): ?int
    {
        return $this->hash;
    }

    public function setHash(int $hash): static
    {
        $this->hash = $hash;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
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

    public function getCoin(): ?Coin
    {
        return $this->coin;
    }

    public function setCoin(?Coin $coin): static
    {
        $this->coin = $coin;

        return $this;
    }

    public function getPool(): ?Pool
    {
        return $this->pool;
    }

    public function setPool(?Pool $pool): static
    {
        $this->pool = $pool;

        return $this;
    }

    /**
     * @return Collection<int, Hardware>
     */
    public function getHardwares(): Collection
    {
        return $this->hardwares;
    }

    public function addHardware(Hardware $hardware): static
    {
        if (!$this->hardwares->contains($hardware)) {
            $this->hardwares->add($hardware);
            $hardware->addBenchmark($this);
        }

        return $this;
    }

    public function removeHardware(Hardware $hardware): static
    {
        if ($this->hardwares->removeElement($hardware)) {
            $hardware->removeBenchmark($this);
        }

        return $this;
    }
}
