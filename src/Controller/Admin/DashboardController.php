<?php

namespace App\Controller\Admin;

use App\Entity\Algorithm;
use App\Entity\Benchmark;
use App\Entity\Chipset;
use App\Entity\Page;
use App\Entity\User;
use App\Entity\Brand;
use App\Entity\Component;
use App\Entity\Post;
use App\Entity\Constructor;
use App\Entity\Category;
use App\Entity\Coin;
use App\Entity\Pool;
use App\Repository\NewsletterEmailRepository;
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
    public function index(): Response
    {
        return $this->render('admin/my-dashboard.html.twig');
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
            MenuItem::linkToCrud('Posts', 'fa fa-file-text', Page::class),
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
                MenuItem::linkToCrud('Tous les articles', 'fa fa-book', Post::class),
                MenuItem::linkToCrud('Ajouter un article', 'fa fa-plus', Post::class)
                    ->setAction('new'),

            ]),
            MenuItem::subMenu('Catégories', 'fa fa-bookmark')->setSubItems([
                MenuItem::linkToCrud('Toutes les catégories', 'fa fa-bookmark-o', Category::class),
                MenuItem::linkToCrud('Ajouter un catégorie', 'fa fa-plus', Category::class)
                    ->setAction('new'),
            ]),

            MenuItem::section(),

            MenuItem::linkToCrud('Benchmarks', 'fa fa-fire', Benchmark::class),

            MenuItem::section('Hardware'),
            MenuItem::linkToCrud('Composants', 'fa fa-microchipset', Component::class),
            MenuItem::linkToCrud('Puces', 'fa fa-microchipset', Chipset::class),
            MenuItem::linkToCrud('Constructeurs', 'fa fa-microchipset', Constructor::class),
            MenuItem::linkToCrud('Marques', 'fa fa-microchipset', Brand::class),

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
}
