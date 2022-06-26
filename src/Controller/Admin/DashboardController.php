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
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;

class DashboardController extends AbstractDashboardController
{
    /**
     * @Route("/admin", name="admin")
     */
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
            MenuItem::linkToCrud('Posts', 'fa fa-users', Posts::class),
            MenuItem::subMenu('Utilisateurs', 'fa fa-user')->setSubItems([
                MenuItem::linkToCrud('Tous les utilisateurs', 'fa fa-users', User::class),
                MenuItem::linkToCrud('Ajouter un nouvel utilisateur', 'fa fa-plus', User::class)
                    ->setAction('new'),
                MenuItem::linkToCrud('Profile', 'fa fa-user', User::class)
                    ->setAction('detail')
                    ->setEntityId($this->get('security.token_storage')->getToken()->getUser()->getId()),
            ]),


            MenuItem::section('Blog'),
            MenuItem::subMenu('Articles', 'fa fa-user')->setSubItems([
                MenuItem::linkToCrud('Tout les Articles', 'fa fa-users', BlogArticle::class),
                MenuItem::linkToCrud('Ajouter Article', 'fa fa-plus', BlogArticle::class)
                    ->setAction('new'),

            ]),
            MenuItem::subMenu('Catégories', 'fa fa-user')->setSubItems([
                MenuItem::linkToCrud('Toute les Catégories', 'fa fa-users', BlogCategory::class),
                MenuItem::linkToCrud('Ajouter Catégories', 'fa fa-plus', BlogCategory::class)
                    ->setAction('new'),
            ]),
            MenuItem::linkToCrud('Commentaires', 'fa fa-user', BlogArticleComment::class),
            MenuItem::linkToCrud('Status', 'fa fa-user', BlogArticleStatus::class),

            MenuItem::section(),

            MenuItem::linkToCrud('Benchmarks', 'fa fa-fire', Benchmark::class),
            MenuItem::section('Hardware'),
            MenuItem::linkToCrud('Composant', 'fa fa-microchip', Component::class),
            MenuItem::linkToCrud('Puce', 'fa fa-microchip', Chip::class),
            MenuItem::linkToCrud('Constructeur', 'fa fa-microchip', Constructor::class),
            MenuItem::linkToCrud('marque', 'fa fa-microchip', Brand::class),

            MenuItem::section('Mining'),
            MenuItem::linkToCrud('Algorithm', 'fa fa-coins', Algorithm::class),
            MenuItem::linkToCrud('Monnaie', 'fa fa-coins', Coin::class),
            MenuItem::linkToCrud('Pool de minage', 'fa fa-coins', Pool::class),
            MenuItem::section(),

            MenuItem::linkToExitImpersonation('Stop impersonation', 'fa fa-exit'),
            MenuItem::linkToLogout('Logout', 'fa fa-exit'),
        ];
        // yield MenuItem::linkToCrud('The Label', 'fas fa-list', EntityClass::class);
    }
}
