<?php

namespace App\DataFixtures;

use App\Entity\Brand;
use App\Entity\Chipset;
use App\Entity\Hardware;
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

        # Chipset
        $chipsets = [];
        for ($i = 0; $i < 100; $i++) {
            $chipset = new Chipset();
            $chipset->setName($faker->unique()->word());
            $chipset->setSlug($slugify->slugify($chipset->getName()));
            $chipset->setProductedAt(DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-20 years')));
            $chipset->setConstructor($faker->randomElement($constructors));

            $chipsets[] = $chipset;
            $manager->persist($chipset);
        }
        # Chipset

        # Component
        $hardwares = [];
        for ($i = 0; $i < 100; $i++) {
            $hardware = new Hardware();
            $hardware->setName($faker->words(3, true));
            $hardware->setSlug($slugify->slugify($hardware->getName()));
            $hardware->setProductedAt(DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-20 years')));
            $hardware->setChipset($faker->randomElement($chipsets));
            $hardware->setBrand($faker->randomElement($brands));
            $hardware->setBandwidth($faker->randomNumber(3));
            $hardware->setFreqBase($faker->randomNumber($faker->randomElement([3, 4])));
            $hardware->setFreqOc($faker->randomNumber($faker->randomElement([3, 4])));
            $hardware->setPower($faker->randomNumber(3));
            $hardware->setPriceUSD($faker->randomNumber($faker->randomElement([2, 3, 4])));
            $hardware->setMemoryInterface($faker->randomNumber(2));

            $hardwares[] = $hardware;
            $manager->persist($hardware);
        }
        # Component

        $manager->flush();
    }

    public static function getGroups(): array
    {
        return ['hardware'];
    }
}
