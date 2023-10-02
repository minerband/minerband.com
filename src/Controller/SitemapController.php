<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class SitemapController extends AbstractController
{
    #[Route('robots.txt', name: 'seo_robots', defaults: ['_format' => 'txt'])]
    public function robots(Request $request): Response
    {
        $hostname = $request->getSchemeAndHttpHost();

        return new Response(
            $this->renderView('sitemap/robots.html.twig', [
                'hostname' => $hostname
            ]),
            200,
            [
                'Content-Type' => 'text/plain'
            ]
        );
    }
}