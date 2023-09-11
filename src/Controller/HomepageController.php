<?php

namespace App\Controller;

use App\Entity\NewsletterEmails;
use App\Form\NewsletterType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomepageController extends AbstractController
{
    /**
     * @Route("/", name="minerband")
     */
    public function index(Request $request, EntityManagerInterface $entityManager): Response
    {
        $task = new NewsletterEmails();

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
            return $this->redirectToRoute('minerband');
        }

        return $this->render('homepage/index.html.twig', [
            'newsletterEmail' => $form->createView(),
        ]);
    }

    #[Route('/nextr', name: 'mentions-legales')]
    public function mentionsLegales(Request $request, EntityManagerInterface $entityManager): Response
    {
        $task = new NewsletterEmails();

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
            return $this->redirectToRoute('minerband');
        }

        return $this->render('homepage/nextr.html.twig', [
            'newsletterEmail' => $form->createView(),
        ]);
    }
}
