<?php

namespace App\Controller;

use App\Repository\CoinRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CalculatorController extends AbstractController
{
    #[Route('/calculator', name: 'app_calculator')]
    public function index(CoinRepository $coinRepository): Response
    {
        $coins = [];
        foreach ($coinRepository->findAll() as $coin) {
            $algos = [];
            foreach ($coin->getAlgorithms() as $algo) {
                $algos[] = [
                    'name' => $algo->getName(),
                    'slug' => $algo->getSlug(),
                ];
            }
            $coins[] = [
                'name' => $coin->getName(),
                'slug' => $coin->getSlug(),
                'usdPerHash' => $coin->getUsdPerHash(),
                'algorithms' => $algos(),
            ];
        }

        return $this->render('calculator/index.html.twig', [
            'coins' => $coins,
        ]);
    }
}
