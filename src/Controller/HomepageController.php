<?php

namespace App\Controller;

use App\Entity\NewsletterEmail;
use App\Form\NewsletterType;
use App\Repository\PostRepository;
use App\Service\Status;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomepageController extends AbstractController
{
    #[Route('/', name: 'app_homepage')]
    public function homepage(
        PostRepository $postRepository,
    ): Response
    {
        return $this->render('homepage/index.html.twig', [
            'posts' => $postRepository->findBy(['status' => Status::STATUS_PUBLISHED], ['createdAt' => 'DESC'], 12)
        ]);
    }
}
