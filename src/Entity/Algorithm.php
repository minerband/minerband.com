<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiFilter;
use ApiPlatform\Core\Annotation\ApiResource;
use App\Repository\AlgorithmRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use ApiPlatform\Core\Bridge\Doctrine\Orm\Filter\SearchFilter;

/**
 *  @ApiResource(
 *     collectionOperations={"get"},
 *     itemOperations={
 *          "get"={
 *               "normalization_context"={"groups"={"algorithm:read", "algorithm:item:get"}}
 *          }
 *     },
 *     normalizationContext={"groups"={"algorithm:read"}},
 * )
 * @ORM\Entity(repositoryClass=AlgorithmRepository::class)
 * @ApiFilter(SearchFilter::class, properties={"title": "partial", "slug": "exact"})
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
     * @Groups({"pool:item:get", "coin:read", "benchmark:read", "algorithm:read"})
     */
    private $name;

    /**
     * @ORM\ManyToMany(targetEntity=Coin::class, mappedBy="algorithm")
     * @Groups({"algorithm:item:get"})
     */
    private $coins;

    /**
     * @ORM\Column(type="string", length=255)
     * @Groups({"algorithm:read", "coin:read"})
     */
    private $slug;

    public function __construct()
    {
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
     * @return Collection<int, Coin>
     */
    public function getCoins(): Collection
    {
        return $this->coins;
    }

    /**
     * @return int
     * @Groups({"algorithm:read"})
     */
    public function getCoinsNumber(): int
    {
        return count($this->coins);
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

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }
}
