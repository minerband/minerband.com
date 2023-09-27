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
        return $this->render('brand/index.html.twig', [
            'title' => "Marques",
            'brands' => $brandRepository->findAll(),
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
