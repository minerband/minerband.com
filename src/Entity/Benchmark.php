<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiFilter;
use ApiPlatform\Core\Annotation\ApiResource;
use App\Repository\BenchmarkRepository;
use Carbon\Carbon;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use ApiPlatform\Core\Bridge\Doctrine\Orm\Filter\SearchFilter;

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
 * @ApiFilter(SearchFilter::class, properties={"user.username": "exact"})
 */
class Benchmark
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     * @Groups({"user:item:get", "pool:item:get", "coin:item:get"})
     */
    private $id;

    /**
     * @ORM\ManyToMany(targetEntity=Component::class, inversedBy="benchmarks")
     * @Groups({"user:item:get", "pool:item:get", "coin:item:get", "benchmark:read", "benchmark:write"})
     */
    private $component;

    /**
     * @ORM\Column(type="integer", length=255, nullable=true)
     * @Groups({"user:item:get", "benchmark:read", "benchmark:write"})
     */
    private $hash;

    /**
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="benchmarks")
     * @Groups({"benchmark:read", "benchmark:write"})
     */
    private $user;

    /**
     * @ORM\Column(type="datetime")
     */
    private $createdAt;

    /**
     * @ORM\ManyToOne(targetEntity=Coin::class, inversedBy="benchmarks")
     * @ORM\JoinColumn(nullable=false)
     * @Groups({"benchmark:read", "benchmark:write"})
     */
    private $coin;

    /**
     * @ORM\ManyToOne(targetEntity=Pool::class, inversedBy="benchmarks")
     * @ORM\JoinColumn(nullable=false)
     * @Groups({"benchmark:read", "benchmark:write"})
     */
    private $pool;

    /**
     * @ORM\Column(type="uuid")
     * @Groups({"benchmark:read"})
     */
    private $uuid;

    public function __construct()
    {
        $this->component = new ArrayCollection();
        $this->createdAt = new \DateTime();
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

    /**
     * @return string
     * @Groups({"benchmark:read"})
     */
    public function getCreatedAtAgo(): string
    {
        return Carbon::instance($this->getCreatedAt())->diffForHumans();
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

    public function getPool(): ?Pool
    {
        return $this->pool;
    }

    public function setPool(?Pool $pool): self
    {
        $this->pool = $pool;

        return $this;
    }

    public function getUuid()
    {
        return $this->uuid;
    }

    public function setUuid($uuid): self
    {
        $this->uuid = $uuid;

        return $this;
    }
}
