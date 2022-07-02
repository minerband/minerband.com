<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MinerbandController extends AbstractController
{
    /**
     * @Route("/", name="minerband")
     * @Route("/{route}", name="minerband_pages", requirements={"route"="^((?!api)(?!images)(?!register)(?!verify)(?!login)(?!logout)(?!_wdt)(?!_profiler)(?!reset-password).)*$"})
     */
    public function index(Request $request, string $route = ''): Response
    {
        switch ($route) {
            case 'hash':
                $title = "Minerband - Convertisseur Hash • Calculez votre vitesse de minage grâce à la calculatrice hash";
                break;
            default:
                $title = "Minerband - Convertissez votre hash et informez vous sur la crypto !";
                break;
        }
        return $this->render('base.html.twig', [
            'title' => $title,
        ]);
    }
}
