<?php

namespace App\Controller;

use App\Repository\HardwareRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Vich\UploaderBundle\Templating\Helper\UploaderHelper;

class ComparatorController extends AbstractController
{
    #[Route('/compare/{slugs}', name: 'app_comparator', requirements: ['slugs' => '([\w-]+)(-vs-([\w-]+))*'], defaults: ['slugs' => ''])]
    public function index(
        string             $slugs,
        HardwareRepository $hardwareRepository,
        Request            $request,
    ): Response
    {
        if ($request->query->get('fetch')) {
            return new Response();
        }

        $hardwares = [];
        $hardwareEntities = [];

        if (!empty($slugs)) {
            $hardwares = explode('-vs-', $slugs);

            $hardwareEntitiesFetch = $hardwareRepository->findBySlugs($hardwares);

            foreach ($hardwareEntitiesFetch as $hardware) {
                $hardwareEntities[] = $hardware->getName();
            }
        }

        return $this->render('comparator/index.html.twig', [
            'hardwares' => $hardwares,
            'hardwareCount' => $hardwareRepository->count([]),
            'hardwareEntities' => $hardwareEntities,
        ]);
    }

    #[Route('/compare/api/results/{slugs}', name: 'api_comparator_results', requirements: ['slugs' => '([\w-]+)(-vs-([\w-]+))*'], defaults: ['slugs' => ''])]
    public function apiResults(
        string             $slugs,
        HardwareRepository $hardwareRepository,
        UploaderHelper     $uploaderHelper,
    ): JsonResponse
    {
        $hardwaresArray = [];

        $hardwares = explode('-vs-', $slugs);

        foreach ($hardwares as $hardware) {
            $hardwareEntity = $hardwareRepository->findOneBy(['slug' => $hardware]);

            if (!$hardwareEntity) {
                continue;
            }

            $hardwaresArray[] = [
                "hardware" => [
                    "name" => $hardwareEntity->getName(),
                    "productedAt" => $hardwareEntity->getProductedAt()->format('Y-m-d'),
                    "freqOc" => $hardwareEntity->getFreqOc(),
                    "freqBase" => $hardwareEntity->getFreqBase(),
                    "bandwidth" => $hardwareEntity->getBandwidth(),
                    "memoryInterface" => $hardwareEntity->getMemoryInterface(),
                    "power" => $hardwareEntity->getPower(),
                    "priceUSD" => $hardwareEntity->getPriceUSD(),
                    "score" => $hardwareEntity->getScore(),
                    "brand" => $hardwareEntity->getBrand()->getName(),
                    "image" => $uploaderHelper->asset($hardwareEntity, 'imageFile'),
                    "slug" => $hardwareEntity->getSlug(),
                    "url" => $this->generateUrl('app_hardware', ['slug' => $hardwareEntity->getSlug()]),
                ],
                "chipset" => [
                    "name" => $hardwareEntity->getChipset()->getName(),
                    "productedAt" => $hardwareEntity->getChipset()->getProductedAt(),
                    "constructor" => $hardwareEntity->getChipset()->getConstructor()->getName(),
                    "image" => $uploaderHelper->asset($hardwareEntity->getChipset(), 'imageFile'),
                    "url" => $this->generateUrl('app_chipset', ['slug' => $hardwareEntity->getChipset()->getSlug()]),
                ],
            ];
        }

        return new JsonResponse($hardwaresArray);
    }

    #[Route('/compare/api/search/{search}', name: 'api_comparator_search', defaults: ['search' => ''])]
    public function apiSearch(
        string             $search,
        HardwareRepository $hardwareRepository,
    ): JsonResponse
    {
        $hardwares = $hardwareRepository->findByName($search);

        $hardwaresArray = array_map(function ($hardware) {
            return [$hardware->getName() => $hardware->getSlug()];
        }, $hardwares);

        return new JsonResponse(array_merge(...$hardwaresArray));

    }
}
