<?php

namespace App\Controller\Collections;

use App\Entity\Algorithm;
use App\Repository\AlgorithmRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AlgorithmController extends AbstractController
{
    #[Route('/algorithms', name: 'app_algorithms')]
    public function algorithms(AlgorithmRepository $algorithmRepository): Response
    {
        return $this->render('algorithm/index.html.twig', [
            'algorithms' => $algorithmRepository->findBy([], ['name' => 'ASC']),
        ]);
    }

    #[Route('/algorithm/{slug}', name: 'app_algorithm')]
    public function algorithm(Algorithm $algorithm): Response
    {
        return $this->render('algorithm/single.html.twig', [
            'algorithm' => $algorithm,
        ]);
    }
}
