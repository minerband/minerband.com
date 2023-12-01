<?php

namespace App\Controller\Collections;

use App\Entity\Chipset;
use App\Repository\ChipsetRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ChipsetController extends AbstractController
{
    #[Route('/chipsets', name: 'app_chipsets')]
    public function chipsets(ChipsetRepository $chipsetRepository): Response
    {
        return $this->render('chipset/index.html.twig', [
            'chipsets' => $chipsetRepository->findBy([], ['productedAt' => 'DESC'])
        ]);
    }

    #[Route('/chipset/{slug}', name: 'app_chipset')]
    public function chipset(Chipset $chipset): Response
    {
        return $this->render('chipset/single.html.twig', [
            'chipset' => $chipset,
        ]);
    }
}
