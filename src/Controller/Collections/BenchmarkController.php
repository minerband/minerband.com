<?php

namespace App\Controller\Collections;

use App\Entity\Benchmark;
use App\Repository\BenchmarkRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class BenchmarkController extends AbstractController
{
    #[Route('/benchmarks', name: 'app_benchmarks')]
    public function benchmarks(BenchmarkRepository $benchmarkRepository): Response
    {
        return $this->render('benchmark/index.html.twig', [
            'benchmarks' => $benchmarkRepository->findBy([], ['createdAt' => 'DESC']),
        ]);
    }

    #[Route('/benchmark/{id}', name: 'app_benchmark')]
    public function benchmark(Benchmark $benchmark): Response
    {
        return $this->render('benchmark/single.html.twig', [
            'benchmark' => $benchmark,
        ]);
    }
}
