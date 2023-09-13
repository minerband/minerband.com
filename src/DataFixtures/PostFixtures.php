<?php

namespace App\DataFixtures;


use App\Entity\Post;
use App\Service\Status;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\String\Slugger\SluggerInterface;

class PostFixtures extends Fixture
{
    public function __construct(
        private readonly SluggerInterface $slugger
    )
    {
    }

    public function load(ObjectManager $manager): void
    {

        $faker = Factory::create('fr_FR');

        for ($i = 0; $i < 20; $i++) {
            $post = new Post();
            $post->setTitle($faker->sentence());
            $post->setSlug($this->slugger->slug($post->getTitle()));
            $post->setContent($faker->paragraphs(5, true));
            $post->setStatus($faker->randomElement([Status::STATUS_PUBLISHED, Status::STATUS_PENDING, Status::STATUS_PRIVATE]));
            $manager->persist($post);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}
