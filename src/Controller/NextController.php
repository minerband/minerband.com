<?php

namespace App\Controller;

use App\Entity\NewsletterEmails;
use App\Form\NewsletterAdvancedType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class NextController extends AbstractController
{
    /**
     * @Route("/next", name="app_next")
     */
    public function index(Request $request, EntityManagerInterface $entityManager): Response
    {
        $task = new NewsletterEmails();

        $form = $this->createForm(NewsletterAdvancedType::class, $task);

        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $entityManager->persist($task);
                $entityManager->flush();

                $this->addFlash('success', 'Votre email a bien été enregistrée !');
            } else {
                $this->addFlash('danger', 'Votre adresse mail a déjà été enregistrée');
            }
            return $this->redirectToRoute('minerband');
        }

        return $this->render('next/index.html.twig', [
            'newsletterEmail' => $form->createView(),
        ]);
    }
}
