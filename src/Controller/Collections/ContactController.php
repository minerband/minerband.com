<?php

namespace App\Controller\Collections;

use App\Form\ContactType;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Annotation\Route;

class ContactController extends AbstractController
{
    /**
     * @Route("/contact", name="app_contact")
     * @throws TransportExceptionInterface
     */
    public function index(MailerInterface $mailer, Request $request): Response
    {
        $form = $this->createForm(ContactType::class);

        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                switch ($form->get('subject')->getData()) {
                    default:
                    case 1:
                        $subject = 'Autre';
                        break;
                    case 2:
                        $subject = 'J\'ai une demande';
                        break;
                    case 3:
                        $subject = 'J\'ai un problème';
                        break;
                    case 4:
                        $subject = 'Je souhaite collaborer';
                        break;
                    case 5:
                        $subject = 'Je souhaite contribuer au développement de minerband';
                        break;
                }

                $emailAdmin = (new TemplatedEmail())
                    ->from('no-reply@minerband.com')
                    ->to('web@omnip.fr')
                    ->replyTo($form->get('email')->getData())
                    ->subject($subject)
                    ->htmlTemplate('contact/_template_admin.html.twig')
                    ->context([
                        'subject' => $subject,
                        'from' => "(" . $form->get('email')->getData() . "), " . $form->get('fullname')->getData(),
                        'message' => $form->get('message')->getData(),
                        'date' => date('d/m/Y H:i:s'),
                    ]);

                $mailer->send($emailAdmin);

                $emailClient = (new TemplatedEmail())
                    ->from('no-reply@minerband.com')
                    ->to($form->get('email')->getData())
                    ->replyTo('support@minerband.com')
                    ->subject('minerband | Nous avons bien reçu votre message')
                    ->htmlTemplate('contact/_template_client.html.twig')
                    ->context([
                        'from' => $form->get('fullname')->getData(),
                    ]);;

                $mailer->send($emailClient);

                $this->addFlash('success', 'Votre message a bien été envoyé !');
            } else {
                $this->addFlash('danger', 'Il y a eu un problème lors de l\'envoi de votre message');
            }
            return $this->redirect($_SERVER['REQUEST_URI']);
        }

        return $this->render('contact/index.html.twig', [
            'contactForm' => $form->createView(),
        ]);
    }
}
