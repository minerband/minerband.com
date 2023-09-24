<?php

namespace App\DataFixtures;

use App\Entity\Algorithm;
use App\Entity\Coin;
use App\Entity\Pool;
use Cocur\Slugify\Slugify;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class CryptoFixtures extends Fixture implements FixtureGroupInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $slugify = new Slugify();

        # Pool
        $pools = [];
        for ($i = 0; $i < 20; $i++) {
            $pool = new Pool();
            $pool->setName($faker->unique()->word());
            $pool->setSlug($slugify->slugify($pool->getName()));
            $pool->setFoundedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-2 years')));

            $pools[] = $pool;
            $manager->persist($pool);
        }
        # Pool

        # Algorithm
        $algorithms = [];
        for ($i = 0; $i < 20; $i++) {
            $algorithm = new Algorithm();
            $algorithm->setName($faker->unique()->word());
            $algorithm->setSlug($slugify->slugify($algorithm->getName()));

            $algorithms[] = $algorithm;
            $manager->persist($algorithm);
        }
        # Algorithm

        # Coin
        for ($i = 0; $i < 20; $i++) {
            $coin = new Coin();
            $coin->setName($faker->unique()->word());
            $coin->setSlug($slugify->slugify($coin->getName()));
            $coin->setUsdPerHash($faker->randomFloat(2, 0.01, 0.1));
            for($j = 0; $j < $faker->numberBetween(0, 3); $j++) $coin->addPool($faker->randomElement($pools));
            for($j = 0; $j < $faker->numberBetween(0, 2); $j++) $coin->addAlgorithm($faker->randomElement($algorithms));
            $manager->persist($coin);
        }
        # Coin

        $manager->flush();
    }

    public static function getGroups(): array
    {
        return ['coins'];
    }
}
