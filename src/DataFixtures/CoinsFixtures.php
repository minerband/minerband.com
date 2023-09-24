<?php

namespace App\DataFixtures;

use App\Entity\Coin;
use Cocur\Slugify\Slugify;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class CoinsFixtures extends Fixture implements FixtureGroupInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $slugify = new Slugify();

        for ($i = 0; $i < 20; $i++) {
            $coin = new Coin();
            $coin->setName($faker->unique()->word());
            $coin->setSlug($slugify->slugify($coin->getName()));
            $coin->setUsdPerHash($faker->randomFloat(2, 0.01, 0.1));
            $manager->persist($coin);
        }

        $manager->flush();
    }

    public static function getGroups(): array
    {
        return ['coins'];
    }
}
