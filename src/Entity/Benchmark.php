<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiResource;
use App\Repository\BenchmarkRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

/**
 *  @ApiResource(
 *     collectionOperations={"get","post"},
 *     itemOperations={
 *          "get"={
 *               "normalization_context"={"groups"={"benchmark:read", "benchmark:item:get"}}
 *          }
 *     },
 *     normalizationContext={"groups"={"benchmark:read"}},
 *     denormalizationContext={"groups"={"benchmark:write"}},
 * )
 * @ORM\Entity(repositoryClass=BenchmarkRepository::class)
 */
class Benchmark
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\ManyToMany(targetEntity=Component::class, inversedBy="benchmarks")
     * @Groups({"benchmark:read"})
     */
    private $component;

    /**
     * @ORM\Column(type="integer", length=255, nullable=true)
     * @Groups({"benchmark:read"})
     */
    private $hash;

    /**
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="benchmarks")
     * @Groups({"benchmark:read"})
     */
    private $user;

    /**
     * @ORM\Column(type="datetime")
     */
    private $createdAt;

    /**
     * @ORM\ManyToOne(targetEntity=Algorithm::class, inversedBy="benchmarks")
     * @ORM\JoinColumn(nullable=false)
     * @Groups({"benchmark:read"})
     */
    private $algorithm;

    /**
     * @ORM\ManyToOne(targetEntity=Coin::class, inversedBy="benchmarks")
     * @ORM\JoinColumn(nullable=false)
     * @Groups({"benchmark:read"})
     */
    private $coin;

    public function __construct()
    {
        $this->component = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, Component>
     */
    public function getComponent(): Collection
    {
        return $this->component;
    }

    public function addComponent(Component $component): self
    {
        if (!$this->component->contains($component)) {
            $this->component[] = $component;
        }

        return $this;
    }

    public function removeComponent(Component $component): self
    {
        $this->component->removeElement($component);

        return $this;
    }

    public function getHash(): ?int
    {
        return $this->hash;
    }

    public function setHash(?int $hash): self
    {
        $this->hash = $hash;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getAlgorithm(): ?Algorithm
    {
        return $this->algorithm;
    }

    public function setAlgorithm(Algorithm $algorithm): self
    {
        $this->algorithm = $algorithm;

        return $this;
    }

    public function getCoin(): ?Coin
    {
        return $this->coin;
    }

    public function setCoin(Coin $coin): self
    {
        $this->coin = $coin;

        return $this;
    }
}
