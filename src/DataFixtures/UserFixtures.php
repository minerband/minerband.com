<?php

namespace App\DataFixtures;

use App\Entity\Algorithm;
use App\Entity\Benchmark;
use App\Entity\Brand;
use App\Entity\Chipset;
use App\Entity\Coin;
use App\Entity\Constructor;
use App\Entity\Hardware;
use App\Entity\Pool;
use App\Entity\User;
use Cocur\Slugify\Slugify;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $hasher
    )
    {
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $slugify = new Slugify();

        # User
        # Admin
        $admin = new User();
        $admin->setEmail('admin@omnip.fr');
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $admin->setUsername('gumbraise');
        $admin->setIsVerified(true);
        $admin->setBiography($faker->sentence());
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setAvatarUrl('https://robohash.org/' . $admin->getEmail());

        $manager->persist($admin);
        # Admin

        # Users
        $users = [];
        for ($i = 0; $i < 20; $i++) {
            $user = new User();
            $user->setEmail($faker->email());
            $user->setPassword($this->hasher->hashPassword($user, 'user123'));
            $user->setUsername($faker->userName());
            $user->setIsVerified($faker->boolean());
            $user->setBiography($faker->randomElement([null, $faker->sentence()]));
            $user->setRoles(['ROLE_USER']);
            $user->setAvatarUrl('https://robohash.org/' . $user->getEmail());

            $users[] = $user;
            $manager->persist($user);
        }
        # Users
        # User

        # Pool
        $pools = [];
        $faker->unique(true);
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
        $faker->unique(true);
        for ($i = 0; $i < 20; $i++) {
            $algorithm = new Algorithm();
            $algorithm->setName($faker->unique()->word());
            $algorithm->setSlug($slugify->slugify($algorithm->getName()));

            $algorithms[] = $algorithm;
            $manager->persist($algorithm);
        }
        # Algorithm

        # Coin
        $coins = [];
        $faker->unique(true);
        for ($i = 0; $i < 20; $i++) {
            $coin = new Coin();
            $coin->setName($faker->unique()->word());
            $coin->setSlug($slugify->slugify($coin->getName()));
            $coin->setUsdPerHash($faker->randomFloat(2, 0.01, 0.1));
            for ($j = 0; $j < $faker->numberBetween(0, 3); $j++) $coin->addPool($faker->randomElement($pools));
            for ($j = 0; $j < $faker->numberBetween(0, 2); $j++) $coin->addAlgorithm($faker->randomElement($algorithms));

            $coins[] = $coin;
            $manager->persist($coin);
        }
        # Coin

        # Brand
        $brands = [];
        $faker->unique(true);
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
        $faker->unique(true);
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
        $faker->unique(true);
        for ($i = 0; $i < 100; $i++) {
            $chipset = new Chipset();
            $chipset->setName($faker->unique()->word);
            $chipset->setSlug($slugify->slugify($chipset->getName()));
            $chipset->setProductedAt(DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-20 years')));
            $chipset->setConstructor($faker->randomElement($constructors));

            $chipsets[] = $chipset;
            $manager->persist($chipset);
        }
        # Chipset

        # Component
        $hardwares = [];
        $faker->unique(true);
        for ($i = 0; $i < 100; $i++) {
            $hardware = new Hardware();
            $hardware->setName($faker->unique()->words(3, true));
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

        # Benchmark
        $faker->unique(true);
        for ($i = 0; $i < 500; $i++) {
            $benchmark = new Benchmark();
            $benchmark->setUser($faker->randomElement([$admin, ...$users]));
            $benchmark->setCoin($faker->randomElement($coins));
            $benchmark->setPool($faker->randomElement($pools));
            $benchmark->setHash($faker->randomNumber($faker->numberBetween(3, 9)));
            for ($j = 0; $j < $faker->numberBetween(0, 3); $j++) $benchmark->addHardware($faker->randomElement($hardwares));

            $manager->persist($benchmark);
        }
        # Benchmark

        $manager->flush();
    }
}
