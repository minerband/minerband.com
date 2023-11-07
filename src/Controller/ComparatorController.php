<?php

namespace App\Controller;

use App\Form\ComparatorInputFormType;
use App\Repository\HardwareRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ComparatorController extends AbstractController
{
    #[Route('/compare/{slugs}', name: 'app_comparator', requirements: ['slugs' => '([\w-]+)(-vs-([\w-]+))*'], defaults: ['slugs' => ''])]
    public function index(
        string             $slugs,
        HardwareRepository $hardwareRepository,
    ): Response
    {
        $hardware = explode('-vs-', $slugs);
        $slugArray = [];
        foreach ($hardware as $slug) {
            if ($hard = $hardwareRepository->findOneBy(['slug' => $slug])) $slugArray[] = $hard;
        }

        $form = $this->createForm(ComparatorInputFormType::class);

        return $this->render('comparator/index.html.twig', [
            'hardwares' => $slugArray,
            'form' => $form->createView(),
        ]);
    }
}
