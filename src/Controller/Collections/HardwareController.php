<?php

namespace App\Controller\Collections;

use App\Entity\Hardware;
use App\Repository\HardwareRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HardwareController extends AbstractController
{
    #[Route('/hardware', name: 'app_hardwares')]
    public function hardwares(HardwareRepository $hardwareRepository): Response
    {
        return $this->render('hardware/index.html.twig', [
            'hardwares' => $hardwareRepository->findBy([], ['productedAt' => 'DESC']),
        ]);
    }

    #[Route('/hardware/{slug}', name: 'app_hardware')]
    public function hardware(Hardware $hardware): Response
    {
        return $this->render('hardware/single.html.twig', [
            'hardware' => $hardware,
        ]);
    }
}
