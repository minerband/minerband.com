<?php

namespace App\Controller;

use App\Repository\AlgorithmRepository;
use App\Repository\BrandRepository;
use App\Repository\ChipsetRepository;
use App\Repository\CoinRepository;
use App\Repository\ConstructorRepository;
use App\Repository\HardwareRepository;
use App\Repository\PageRepository;
use App\Repository\PoolRepository;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use App\Service\Status;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Vich\UploaderBundle\Templating\Helper\UploaderHelper;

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

    #[Route('sitemap.xml', name: 'sitemap', defaults: ['_format' => 'xml'])]
    public function sitemap(
        Request               $request,
        UploaderHelper        $uploaderHelper,

        BrandRepository       $brandRepository,
        ConstructorRepository $constructorRepository,
        ChipsetRepository     $chipsetRepository,
        HardwareRepository    $hardwareRepository,
        PoolRepository        $poolRepository,
        CoinRepository        $coinRepository,
        AlgorithmRepository   $algorithmRepository,
        PostRepository        $postRepository,
        PageRepository        $pageRepository,
        UserRepository        $userRepository,
    ): Response
    {
        $hostname = $request->getSchemeAndHttpHost();

        $urls = [];

        $urls[] = [
            'loc' => $this->generateUrl('app_homepage'),
            'priority' => 1
        ];
        $urls[] = [
            'loc' => $this->generateUrl('app_calculator'),
            'priority' => 0.9
        ];
        $urls[] = [
            'loc' => $this->generateUrl('app_contact'),
            'priority' => 0.9
        ];
        $urls[] = [
            'loc' => $this->generateUrl('app_brands'),
            'priority' => 0.9
        ];
        $urls[] = [
            'loc' => $this->generateUrl('app_constructors'),
            'priority' => 0.9
        ];
        $urls[] = [
            'loc' => $this->generateUrl('app_chipsets'),
            'priority' => 0.9
        ];
        $urls[] = [
            'loc' => $this->generateUrl('app_hardwares'),
            'priority' => 0.9
        ];
        $urls[] = [
            'loc' => $this->generateUrl('app_pools'),
            'priority' => 0.9
        ];
        $urls[] = [
            'loc' => $this->generateUrl('app_coins'),
            'priority' => 0.9
        ];
        $urls[] = [
            'loc' => $this->generateUrl('app_algorithms'),
            'priority' => 0.9
        ];
        $urls[] = [
            'loc' => $this->generateUrl('app_blog_index'),
            'priority' => 0.9
        ];


        foreach ($brandRepository->findAll() as $brand) {
            $urls[] = [
                'loc' => $this->generateUrl('app_brand', ['slug' => $brand->getSlug()]),
                'lastmod' => $brand->getCreatedAt()->format('c'),
                'changefreq' => 'weekly',
                'priority' => 0.8,
                'image' => [
                    'loc' => $uploaderHelper->asset($brand, 'logoFile'),
                    'title' => $brand->getName()
                ]
            ];
        }
        foreach ($constructorRepository->findAll() as $constructor) {
            $urls[] = [
                'loc' => $this->generateUrl('app_constructor', ['slug' => $constructor->getSlug()]),
                'lastmod' => $constructor->getCreatedAt()->format('c'),
                'changefreq' => 'weekly',
                'priority' => 0.8,
                'image' => [
                    'loc' => $uploaderHelper->asset($constructor, 'logoFile'),
                    'title' => $constructor->getName()
                ]
            ];
        }
        foreach ($chipsetRepository->findAll() as $chipset) {
            $urls[] = [
                'loc' => $this->generateUrl('app_chipset', ['slug' => $chipset->getSlug()]),
                'lastmod' => $chipset->getCreatedAt()->format('c'),
                'changefreq' => 'weekly',
                'priority' => 0.8,
                'image' => [
                    'loc' => $uploaderHelper->asset($chipset, 'imageFile'),
                    'title' => $chipset->getName()
                ]
            ];
        }
        foreach ($hardwareRepository->findAll() as $hardware) {
            $urls[] = [
                'loc' => $this->generateUrl('app_hardware', ['slug' => $hardware->getSlug()]),
                'lastmod' => $hardware->getCreatedAt()->format('c'),
                'changefreq' => 'weekly',
                'priority' => 0.8,
                'image' => [
                    'loc' => $uploaderHelper->asset($hardware, 'imageFile'),
                    'title' => $hardware->getName()
                ]
            ];
        }
        foreach ($poolRepository->findAll() as $pool) {
            $urls[] = [
                'loc' => $this->generateUrl('app_pool', ['slug' => $pool->getSlug()]),
                'lastmod' => $pool->getCreatedAt()->format('c'),
                'changefreq' => 'weekly',
                'priority' => 0.8,
                'image' => [
                    'loc' => $uploaderHelper->asset($pool, 'logoFile'),
                    'title' => $pool->getName()
                ]
            ];
        }
        foreach ($coinRepository->findAll() as $coin) {
            $urls[] = [
                'loc' => $this->generateUrl('app_coin', ['slug' => $coin->getSlug()]),
                'lastmod' => $coin->getCreatedAt()->format('c'),
                'changefreq' => 'weekly',
                'priority' => 0.8,
                'image' => [
                    'loc' => $uploaderHelper->asset($coin, 'logoFile'),
                    'title' => $coin->getName()
                ]
            ];
        }
        foreach ($algorithmRepository->findAll() as $algorithm) {
            $urls[] = [
                'loc' => $this->generateUrl('app_algorithm', ['slug' => $algorithm->getSlug()]),
                'lastmod' => $algorithm->getCreatedAt()->format('c'),
                'changefreq' => 'weekly',
                'priority' => 0.8,
            ];
        }

        foreach ($postRepository->findBy(['status' => Status::STATUS_PUBLISHED]) as $post) {
            $urls[] = [
                'loc' => $this->generateUrl('app_blog_article', ['slug' => $post->getSlug()]),
                'lastmod' => $post->getUpdatedAt()->format('c'),
                'changefreq' => 'daily',
                'priority' => 0.7,
                'image' => [
                    'loc' => $uploaderHelper->asset($post, 'imageFile'),
                    'title' => $post->getTitle()
                ]
            ];
        }
        foreach ($pageRepository->findBy(['status' => Status::STATUS_PUBLISHED]) as $page) {
            $urls[] = [
                'loc' => $this->generateUrl('app_blog_article', ['slug' => $page->getSlug()]),
                'lastmod' => $page->getUpdatedAt()->format('c'),
                'changefreq' => 'daily',
                'priority' => 0.7,
            ];
        }

        foreach ($userRepository->findAll() as $user) {
            $urls[] = [
                'loc' => $this->generateUrl('app_profile', ['username' => $user->getUsername()]),
                'lastmod' => $user->getUpdatedAt()->format('c'),
                'changefreq' => 'daily',
                'priority' => 0.6,
                'image' => [
                    'local' => false,
                    'loc' => $user->getAvatarUrl(),
                    'title' => $user->getUsername()
                ]
            ];
        }

        return new Response(
            $this->renderView('sitemap/sitemap.html.twig', [
                'urls' => $urls,
                'hostname' => $hostname
            ]),
            200,
            [
                'Content-Type' => 'text/xml'
            ]
        );
    }
}