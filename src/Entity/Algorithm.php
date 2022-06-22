<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiResource;
use App\Repository\AlgorithmRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 *  @ApiResource(
 *     collectionOperations={"get"},
 *     itemOperations={"get"}
 * )
 * @ORM\Entity(repositoryClass=AlgorithmRepository::class)
 */




class Algorithm
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $name;

    /**
     * @ORM\OneToMany(targetEntity=Benchmark::class, mappedBy="algorithm")
     */
    private $benchmarks;

    /**
     * @ORM\ManyToMany(targetEntity=Coin::class, mappedBy="algorithm")
     */
    private $coins;

    public function __construct()
    {
        $this->benchmarks = new ArrayCollection();
        $this->coins = new ArrayCollection();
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
     * @return Collection<int, Benchmark>
     */
    public function getBenchmarks(): Collection
    {
        return $this->benchmarks;
    }

    public function addBenchmark(Benchmark $benchmark): self
    {
        if (!$this->benchmarks->contains($benchmark)) {
            $this->benchmarks[] = $benchmark;
            $benchmark->setAlgorithm($this);
        }

        return $this;
    }

    public function removeBenchmark(Benchmark $benchmark): self
    {
        if ($this->benchmarks->removeElement($benchmark)) {
            // set the owning side to null (unless already changed)
            if ($benchmark->getAlgorithm() === $this) {
                $benchmark->setAlgorithm(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Coin>
     */
    public function getCoins(): Collection
    {
        return $this->coins;
    }

    public function addCoin(Coin $coin): self
    {
        if (!$this->coins->contains($coin)) {
            $this->coins[] = $coin;
            $coin->addAlgorithm($this);
        }

        return $this;
    }

    public function removeCoin(Coin $coin): self
    {
        if ($this->coins->removeElement($coin)) {
            $coin->removeAlgorithm($this);
        }

        return $this;
    }
}
