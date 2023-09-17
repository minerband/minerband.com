<?php

namespace App\Controller;

use App\Entity\NewsletterEmail;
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
        $task = new NewsletterEmail();

        $form = $this->createForm(NewsletterAdvancedType::class, $task);

        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                switch ($form->get('how_they_know_us')->getData()) {
                    default:
                    case 1:
                        $howTheyKnowUs = 'Autre';
                        break;
                    case 2:
                        $howTheyKnowUs = 'Un ami m\'a parlé de minerband';
                        break;
                    case 3:
                        $howTheyKnowUs = 'J\'ai vu une publicité minerband';
                        break;
                    case 4:
                        $howTheyKnowUs = 'Sur un blog/forum de cryptomonnaie ou Web 3.0';
                        break;
                    case 5:
                        $howTheyKnowUs = 'Via les réseaux sociaux (Facebook, Instagram, Snapchat, ...)';
                        break;
                    case 6:
                        $howTheyKnowUs = 'Via un moteur de recherche (Google, Bing, Yahoo, ...)';
                        break;
                    case 7:
                        $howTheyKnowUs = 'Par hasard';
                        break;
                }

                $entityManager->persist($task);
                $entityManager->flush();

                $this->addFlash('success', 'Votre email a bien été enregistrée !');
                return $this->redirectToRoute('app_homepage');
            } else {
                $this->addFlash('danger', 'Votre adresse mail a déjà été enregistrée');
                return $this->redirect($_SERVER['REQUEST_URI']);
            }
        }

        return $this->render('next/index.html.twig', [
            'newsletterEmail' => $form->createView(),
            'newsletterEmailModal' => $form->createView(),
        ]);
    }
}
