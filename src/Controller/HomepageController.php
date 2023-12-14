<?php

namespace App\Controller;

use App\Entity\NewsletterEmail;
use App\Entity\Page;
use App\Form\NewsletterType;
use App\Repository\PostRepository;
use App\Service\Status;
use Doctrine\ORM\EntityManagerInterface;
use MarcW\Heroicons\Heroicons;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

class HomepageController extends AbstractController
{
    #[Route('/', name: 'app_homepage')]
    public function homepage(
        PostRepository $postRepository,
    ): Response
    {
        return $this->render('homepage/index.html.twig', [
            'posts' => $postRepository->findBy(['status' => Status::STATUS_PUBLISHED], ['createdAt' => 'DESC'], 12)
        ])->setCache([
            'public' => true,
            'max_age' => 31536000,
            's_maxage' => 31536000,
            'immutable' => true,
            'last_modified' => new \DateTime('now'),
            'etag' => md5('homepage'),
        ]);
    }

    #[Route('/contributors', name: 'app_contributors')]
    public function contributors(): Response
    {
        $contributors = [
            [
                'github' => "https://github.com/Gumbraise",
                'name' => "Gumbraise",
                'location' => "Saint-Lô, France",
            ],
            [
                'github' => "https://github.com/Makou46",
                'name' => "Makou",
                'location' => "Saint-Lô, France",
            ],
            [
                'github' => "https://github.com/cubikean",
                'name' => "Cubikean",
                'location' => "Saint-Lô, France",
            ],
            [
                'github' => "https://github.com/Phobetore",
                'name' => "π-thagore",
                'location' => "France",
            ],
        ];

        return $this->render('contributors/index.html.twig', [
            'contributors' => $contributors,
        ]);
    }

    #[Route('/{slug}', name: 'app_page', priority: -1)]
    public function page(Page $page): Response
    {
        if ($page->getStatus() === Status::STATUS_PRIVATE && !$this->isGranted('ROLE_ADMIN')) throw $this->createNotFoundException();

        return $this->render('page/index.html.twig', [
            'page' => $page,
        ]);
    }

    #[Route('/newsletter', name: 'app_newsletter', methods: ['POST'])]
    public function newsletterFragment(
        Request                $request,
        EntityManagerInterface $entityManager,
        TranslatorInterface    $translator,
    ): Response
    {
        $newsletterEmail = new NewsletterEmail();
        $form = $this->createForm(NewsletterType::class, $newsletterEmail);

        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $entityManager->persist($newsletterEmail);
                try {
                    $entityManager->flush();
                } catch (\Exception $e) {
                    return new Response('<span class="text-red-600">' . Heroicons::get("x-circle", Heroicons::STYLE_OUTLINE, [
                            "class" => "inline-block w-5 h-5",
                            "stroke" => "currentColor",
                            "fill" => "transparent",
                        ]) . $translator->trans('error_message', [], 'newsletter') . '</span>', Response::HTTP_CONFLICT);
                }

                return new Response('<span class="text-green-500">' . Heroicons::get("check-circle", Heroicons::STYLE_OUTLINE, [
                        "class" => "inline-block w-5 h-5",
                        "stroke" => "currentColor",
                        "fill" => "transparent",
                    ]) . $translator->trans('success_message', [], 'newsletter') . '</span>', Response::HTTP_CREATED);
            } else {
                return new Response('<span class="text-red-600">' . Heroicons::get("x-circle", Heroicons::STYLE_OUTLINE, [
                        "class" => "inline-block w-5 h-5",
                        "stroke" => "currentColor",
                        "fill" => "transparent",
                    ]) . $translator->trans('error_message', [], 'newsletter') . '</span>', Response::HTTP_BAD_REQUEST);
            }
        }

        return $this->render('_includes/_newsletter.html.twig', [
            'newsletter' => $form->createView(),
        ]);
    }
}
