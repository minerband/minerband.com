<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public const ADMIN_USER_REFERENCE = 'admin-user';

    public function __construct(
        private readonly UserPasswordHasherInterface $hasher
    )
    {
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        $admin = new User();
        $admin->setEmail('admin@omnip.fr');
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $admin->setUsername('gumbraise');
        $admin->setIsVerified(true);
        $admin->setBiography($faker->sentence());
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setAvatarUrl('https://robohash.org/' . $admin->getEmail());
        $manager->persist($admin);

        for ($i = 0; $i < 20; $i++) {
            $user = new User();
            $user->setEmail($faker->email());
            $user->setPassword($this->hasher->hashPassword($user, 'user123'));
            $user->setUsername($faker->userName());
            $user->setIsVerified($faker->boolean());
            $user->setBiography($faker->randomElement([null, $faker->sentence()]));
            $user->setRoles(['ROLE_USER']);
            $user->setAvatarUrl('https://robohash.org/' . $user->getEmail());
            $manager->persist($user);
        }

        $manager->flush();
        $this->addReference(self::ADMIN_USER_REFERENCE, $admin);

        dd($this->hasReference(UserFixtures::ADMIN_USER_REFERENCE));

    }
}
