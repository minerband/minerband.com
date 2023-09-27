<?php

namespace App\DataFixtures;

use App\Entity\Brand;
use App\Entity\Chip;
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

        $manager->flush();
    }

    public static function getGroups(): array
    {
        return ['component'];
    }
}
