<?php

namespace App\Controller\Collections;

use App\Entity\Pool;
use App\Repository\PoolRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PoolController extends AbstractController
{
    #[Route('/pools', name: 'app_pools')]
    public function pools(PoolRepository $poolRepository): Response
    {
        return $this->render('pool/index.html.twig', [
            'pools' => $poolRepository->findBy([], ['name' => 'ASC']),
        ]);
    }

    #[Route('/pool/{slug}', name: 'app_pool')]
    public function pool(Pool $pool): Response
    {
        return $this->render('pool/single.html.twig', [
            'pool' => $pool,
        ]);
    }
}
