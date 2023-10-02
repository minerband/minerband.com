<?php

namespace App\Controller;

use App\Form\ContactType;
use MarcW\Heroicons\Heroicons;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

class ContactController extends AbstractController
{
    #[Route(path: '/contact', name: 'app_contact')]
    public function index(
        TranslatorInterface $translator,
        MailerInterface     $mailer,
        Request             $request,
    ): Response
    {
        $form = $this->createForm(ContactType::class);
        $subjects = array_flip($form->get('subject')->getConfig()->getOption('choices'));

        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $emailAdmin = (new TemplatedEmail())
                    ->from('no-reply@minerband.com')
                    ->to('web@omnip.fr')
                    ->replyTo($form->get('email')->getData())
                    ->subject($subjects[$form->get('subject')->getData()])
                    ->htmlTemplate('contact/_template_admin.html.twig')
                    ->context([
                        'subject' => $subjects[$form->get('subject')->getData()],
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

                return new Response(
                    '<span class="text-green-500">' . Heroicons::get("check-circle", Heroicons::STYLE_OUTLINE, [
                        "class" => "inline-block w-5 h-5",
                        "stroke" => "currentColor",
                        "fill" => "transparent",
                    ]) . $translator->trans('form.success_message', [], 'contact') . '</span>',
                    Response::HTTP_CREATED
                );
            } else {
                return new Response(
                    '<span class="text-red-600">' . Heroicons::get("x-circle", Heroicons::STYLE_OUTLINE, [
                        "class" => "inline-block w-5 h-5",
                        "stroke" => "currentColor",
                        "fill" => "transparent",
                    ]) . $translator->trans('form.error_message', [], 'contact') . '</span>',
                    Response::HTTP_BAD_REQUEST
                );
            }
        }

        return $this->render('contact/index.html.twig', [
            'contactForm' => $form->createView(),
        ]);
    }
}
