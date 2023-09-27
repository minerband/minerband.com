<?php

namespace App\DataFixtures;

use App\Entity\Brand;
use Cocur\Slugify\Slugify;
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

        $manager->flush();
    }

    public static function getGroups(): array
    {
        return ['component'];
    }
}
