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
    public function index(string $slugs): Response
    {
        $hardwares = [];
        if (!empty($slugs)) $hardwares = explode('-vs-', $slugs);

        $form = $this->createForm(ComparatorInputFormType::class);

        return $this->render('comparator/index.html.twig', [
            'hardwares' => $hardwares,
            'form' => $form->createView(),
        ]);
    }
}
