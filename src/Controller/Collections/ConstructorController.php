<?php

namespace App\Controller\Collections;

use App\Entity\Constructor;
use App\Repository\ConstructorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ConstructorController extends AbstractController
{
    #[Route('/constructors', name: 'app_constructors')]
    public function constructors(ConstructorRepository $constructorRepository): Response
    {
        return $this->render('_components/mega-container.html.twig', [
            'type' => [
                "name" => "constructor",
                "slug" => "app_constructor",
            ],
            'contents' => $constructorRepository->findBy([], ['name' => 'ASC']),
        ]);
    }

    #[Route('/constructor/{slug}', name: 'app_constructor')]
    public function constructor(Constructor $constructor): Response
    {
        return $this->render('constructor/constructor.html.twig', [
            'constructor' => $constructor,
        ]);
    }
}
