<?php

namespace App\Controller\Collections;

use App\Entity\Chip;
use App\Repository\ChipRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ChipController extends AbstractController
{
    #[Route('/chips', name: 'app_chips')]
    public function chips(ChipRepository $chipRepository): Response
    {
        return $this->render('chip/index.html.twig', [
            'chips' => $chipRepository->findAll(),
        ]);
    }

    #[Route('/chip/{slug}', name: 'app_chip')]
    public function chip(Chip $chip): Response
    {
        return $this->render('chip/single.html.twig', [
            'chip' => $chip,
        ]);
    }
}
