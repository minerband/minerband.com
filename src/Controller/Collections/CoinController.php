<?php

namespace App\Controller\Collections;

use App\Entity\Coin;
use App\Repository\CoinRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CoinController extends AbstractController
{
    #[Route('/coins', name: 'app_coins')]
    public function coins(CoinRepository $coinRepository): Response
    {
        return $this->render('coin/index.html.twig', [
            'coins' => $coinRepository->findBy([], ['name' => 'ASC']),
        ]);
    }

    #[Route('/coin/{slug}', name: 'app_coin')]
    public function coin(Coin $coin): Response
    {
        return $this->render('coin/single.html.twig', [
            'coin' => $coin,
        ]);
    }
}
