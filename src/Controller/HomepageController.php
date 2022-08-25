<?php

namespace App\Controller;

use App\Form\NewsletterType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomepageController extends AbstractController
{
    /**
     * @Route("/", name="minerband")
     */
    public function index(Request $request): Response
    {
        $task = new NewsletterType();

        $form = $this->createForm(NewsletterType::class, $task);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // $form->getData() holds the submitted values
            // but, the original `$task` variable has also been updated
            $task = $form->getData();

            // ... perform some action, such as saving the task to the database

            $this->addFlash('success', 'Votre email a bien été enregistrée !');
            return $this->redirectToRoute('minerband');
        }

        return $this->render('homepage/index.html.twig', [
            'form' => $form,
        ]);
    }
}
