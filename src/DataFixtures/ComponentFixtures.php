<?php

namespace App\DataFixtures;

use App\Entity\Brand;
use App\Entity\Chip;
use App\Entity\Component;
use App\Entity\Constructor;
use Cocur\Slugify\Slugify;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class ComponentFixtures extends Fixture implements FixtureGroupInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $slugify = new Slugify();

        # Brand
        $brands = [];
        for ($i = 0; $i < 20; $i++) {
            $brand = new Brand();
            $brand->setName($faker->unique()->word());
            $brand->setSlug($slugify->slugify($brand->getName()));
            $brand->setDescription($faker->paragraphs(3, true));

            $brands[] = $brand;
            $manager->persist($brand);
        }
        # Brand

        # Constructor
        $constructors = [];
        for ($i = 0; $i < 20; $i++) {
            $constructor = new Constructor();
            $constructor->setName($faker->unique()->word());
            $constructor->setSlug($slugify->slugify($constructor->getName()));
            $constructor->setDescription($faker->paragraphs(3, true));

            $constructors[] = $constructor;
            $manager->persist($constructor);
        }
        # Constructor

        # Chip
        $chips = [];
        for ($i = 0; $i < 100; $i++) {
            $chip = new Chip();
            $chip->setName($faker->unique()->word());
            $chip->setSlug($slugify->slugify($chip->getName()));
            $chip->setProductedAt(DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-20 years')));
            $chip->setConstructor($faker->randomElement($constructors));

            $chips[] = $chip;
            $manager->persist($chip);
        }
        # Chip

        # Component
        $components = [];
        for ($i = 0; $i < 100; $i++) {
            $component = new Component();
            $component->setName($faker->words(3, true));
            $component->setSlug($slugify->slugify($component->getName()));
            $component->setProductedAt(DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-20 years')));
            $component->setChip($faker->randomElement($chips));
            $component->setBrand($faker->randomElement($brands));
            $component->setBandwidth($faker->randomNumber(3));
            $component->setFreqBase($faker->randomNumber($faker->randomElement([3, 4])));
            $component->setFreqOc($faker->randomNumber($faker->randomElement([3, 4])));
            $component->setPower($faker->randomNumber(3));
            $component->setPriceUSD($faker->randomNumber($faker->randomElement([2, 3, 4])));
            $component->setMemoryInterface($faker->randomNumber(2));

            $components[] = $component;
            $manager->persist($component);
        }
        # Component

        $manager->flush();
    }

    public static function getGroups(): array
    {
        return ['component'];
    }
}
