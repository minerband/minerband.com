<?php

namespace App\Controller\Collections;

use App\Entity\Brand;
use App\Repository\BrandRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class BrandController extends AbstractController
{
    #[Route('/brands', name: 'app_brands')]
    public function brands(BrandRepository $brandRepository): Response
    {
        return $this->render('_components/mega-container.html.twig', [
            'type' => [
                "name" => "brand",
                "slug" => "app_brand",
            ],
            'contents' => $brandRepository->findBy([], ['name' => 'ASC']),
        ]);
    }

    #[Route('/brand/{slug}', name: 'app_brand')]
    public function brand(Brand $brand): Response
    {
        return $this->render('brand/brand.html.twig', [
            'brand' => $brand,
        ]);
    }
}
