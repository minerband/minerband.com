<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class NextController extends AbstractController
{
    /**
     * @Route("/next", name="app_next")
     */
    public function index(): Response
    {
        return $this->render('next/index.html.twig', [
            'controller_name' => 'NextController',
        ]);
    }
}
