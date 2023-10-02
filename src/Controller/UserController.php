<?php

namespace App\Controller;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class UserController extends AbstractController
{
    #[Route('/profile/{username}', name: 'app_profile')]
    public function profile(User $user): Response
    {
        return $this->render('security/index.html.twig', [
            'user' => $user,
        ]);
    }
}
