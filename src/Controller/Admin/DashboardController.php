<?php

namespace App\Controller\Admin;

use App\Entity\Algorithm;
use App\Entity\Benchmark;
use App\Entity\Chip;
use App\Entity\Posts;
use App\Entity\User;
use App\Entity\Brand;
use App\Entity\Component;
use App\Entity\BlogArticle;
use App\Entity\Constructor;
use App\Entity\BlogCategory;
use App\Entity\BlogArticleStatus;
use App\Entity\BlogArticleComment;
use App\Entity\Coin;
use App\Entity\Pool;
use App\Repository\NewsletterEmailsRepository;
use App\Repository\UserRepository;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;

class DashboardController extends AbstractDashboardController
{
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/admin', name: 'admin')]
    public function index(ChartBuilderInterface $chartBuilder = null, UserRepository $userRepository = null, NewsletterEmailsRepository $newsletterEmailsRepository = null): Response
    {
        assert(null !== $chartBuilder);
        assert(null !== $userRepository);
        assert(null !== $newsletterEmailsRepository);

        return $this->render('admin/my-dashboard.html.twig', [
            'registeredUsersChart' => $this->userChart($chartBuilder, $userRepository),
            'usersLast' => $userRepository->findBy(
                array(),
                array('id' => 'DESC'),
                10,
                0
            ),
            'newsletterChart' => $this->newsletterChart($chartBuilder, $newsletterEmailsRepository),
            'newsletterLast' => $newsletterEmailsRepository->findBy(
                array(),
                array('id' => 'DESC'),
                10,
                0
            ),
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Minerband Com');
    }

    public function configureMenuItems(): iterable
    {
        return [
            MenuItem::linkToDashboard('Dashboard', 'fa fa-dashboard'),
            MenuItem::linkToCrud('Posts', 'fa fa-file-text', Posts::class),
            MenuItem::subMenu('Utilisateurs', 'fa fa-user')->setSubItems([
                MenuItem::linkToCrud('Tous les utilisateurs', 'fa fa-users', User::class),
                MenuItem::linkToCrud('Ajouter un nouvel utilisateur', 'fa fa-plus', User::class)
                    ->setAction('new'),
//                MenuItem::linkToCrud('Profil', 'fa fa-user', User::class)
//                    ->setAction('detail')
//                    ->setEntityId($this->getUser()->getUserIdentifier()),
            ]),


            MenuItem::section('Blog'),
            MenuItem::subMenu('Articles', 'fa fa-file-text')->setSubItems([
                MenuItem::linkToCrud('Tous les articles', 'fa fa-book', BlogArticle::class),
                MenuItem::linkToCrud('Ajouter un article', 'fa fa-plus', BlogArticle::class)
                    ->setAction('new'),

            ]),
            MenuItem::subMenu('Catégories', 'fa fa-bookmark')->setSubItems([
                MenuItem::linkToCrud('Toutes les catégories', 'fa fa-bookmark-o', BlogCategory::class),
                MenuItem::linkToCrud('Ajouter un catégorie', 'fa fa-plus', BlogCategory::class)
                    ->setAction('new'),
            ]),
            MenuItem::linkToCrud('Commentaires', 'fa fa-comments', BlogArticleComment::class),
            MenuItem::linkToCrud('Status', 'fa fa-th-list', BlogArticleStatus::class),

            MenuItem::section(),

            MenuItem::linkToCrud('Benchmarks', 'fa fa-fire', Benchmark::class),

            MenuItem::section('Hardware'),
            MenuItem::linkToCrud('Composants', 'fa fa-microchip', Component::class),
            MenuItem::linkToCrud('Puces', 'fa fa-microchip', Chip::class),
            MenuItem::linkToCrud('Constructeurs', 'fa fa-microchip', Constructor::class),
            MenuItem::linkToCrud('Marques', 'fa fa-microchip', Brand::class),

            MenuItem::section('Mining'),
            MenuItem::linkToCrud('Algorithmes', 'fa fa-coins', Algorithm::class),
            MenuItem::linkToCrud('Cryptomonnaies', 'fa fa-coins', Coin::class),
            MenuItem::linkToCrud('Pools de minage', 'fa fa-coins', Pool::class),
            MenuItem::section(),

            MenuItem::linkToExitImpersonation('Quitter le panel', 'fa fa-exit'),
            MenuItem::linkToLogout('Logout', 'fa fa-exit'),
        ];
        // yield MenuItem::linkToCrud('The Label', 'fas fa-list', EntityClass::class);
    }

    public function configureActions(): Actions
    {
        return parent::configureActions()
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
            ->update(Crud::PAGE_DETAIL, Action::EDIT, static function (Action $action) {
                return $action->setIcon('fa fa-edit');
            })
            ->update(Crud::PAGE_DETAIL, Action::INDEX, static function (Action $action) {
                return $action->setIcon('fa fa-list');
            });
    }

    public function configureAssets(): Assets
    {
        return parent::configureAssets()
            ->addWebpackEncoreEntry('admin');
    }

    private function userChart(ChartBuilderInterface $chartBuilder, UserRepository $userRepository): Chart
    {
        $currentYear = [];
        $lastYear = [];

        for ($i = 1; $i <= 12; $i++) {
            $currentYear[] += $userRepository->countByMonth(2022, $i);
            $lastYear[] += $userRepository->countByMonth(2021, $i);
        }

        $chart = $chartBuilder->createChart(Chart::TYPE_LINE);
        $chart->setData([
            'labels' => ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'],
            'datasets' => [
                [
                    'label' => '2022',
                    'backgroundColor' => '#6BC4CA',
                    'borderColor' => '#6BC4CA',
                    'data' => $currentYear,
                ],
                [
                    'label' => '2021',
                    'backgroundColor' => '#422665',
                    'borderColor' => '#422665',
                    'data' => $lastYear,
                ],
            ],
        ]);

        $chart->setOptions([
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1
                    ]
                ],
            ],
            'plugins' => [
                'title' => [
                    'display' => true,
                    'text' => 'Utilisateurs inscrits'
                ]
            ]
        ]);

        return $chart;
    }

    private function newsletterChart(ChartBuilderInterface $chartBuilder, NewsletterEmailsRepository $newsletterEmailsRepository): Chart
    {
        $currentYear = [];

        for ($i = 1; $i <= 12; $i++) {
            $currentYear[] += $newsletterEmailsRepository->countByMonth($i);
        }

        $chart = $chartBuilder->createChart(Chart::TYPE_LINE);
        $chart->setData([
            'labels' => ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'],
            'datasets' => [
                [
                    'label' => '2022',
                    'backgroundColor' => '#6BC4CA',
                    'borderColor' => '#6BC4CA',
                    'data' => $currentYear,
                ],
            ],
        ]);

        $chart->setOptions([
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1
                    ]
                ],
            ],
            'plugins' => [
                'title' => [
                    'display' => true,
                    'text' => 'Inscriptions à la Newsletter'
                ]
            ]
        ]);

        return $chart;
    }
}
