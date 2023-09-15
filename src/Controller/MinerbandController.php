<?php

namespace App\Controller;

use App\Entity\NewsletterEmail;
use App\Form\NewsletterType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MinerbandController extends AbstractController
{
    #[Route('/{route}', name: 'minerband_pages', requirements: ['route' => '^((?!api)(?!next)(?!contact)(?!images)(?!register)(?!verify)(?!login)(?!logout)(?!_wdt)(?!_profiler)(?!reset-password).)*$'], priority: -1)]
    public function index(EntityManagerInterface $entityManager, Request $request, string $route = ''): Response
    {
        $task = new NewsletterEmail();

        $form = $this->createForm(NewsletterType::class, $task);

        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $entityManager->persist($task);
                $entityManager->flush();

                $this->addFlash('success', 'Votre email a bien été enregistrée !');
            } else {
                $this->addFlash('danger', 'Votre adresse mail a déjà été enregistrée');
            }
            return $this->redirect($_SERVER['REQUEST_URI']);
        }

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
            'newsletterEmail' => $form->createView(),
        ]);
    }
}
