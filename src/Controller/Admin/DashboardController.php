<?php

namespace App\Controller\Admin;

use App\Entity\BlogArticle;
use App\Entity\Component;
use App\Entity\BlogArticleComment;
use App\Entity\BlogArticleStatus;
use App\Entity\BlogCategory;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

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
            MenuItem::linkToDashboard('Dashboard', 'fa fa-home'),

            MenuItem::section('Users'),
            MenuItem::subMenu('Users', 'fa fa-user')->setSubItems([
                MenuItem::linkToCrud('All users', 'fa fa-users', User::class),
                MenuItem::linkToCrud('Add new', 'fa fa-plus', User::class)
                    ->setAction('new'),
                MenuItem::linkToCrud('Profile', 'fa fa-user', User::class)
                    ->setAction('detail')
                    ->setEntityId($this->get('security.token_storage')->getToken()->getUser()->getId()),
            ]),


            MenuItem::section('Blog'),
            MenuItem::linkToCrud('Articles', 'fa fa-user', BlogArticle::class),
            MenuItem::linkToCrud('Commentaires', 'fa fa-user', BlogArticleComment::class),
            MenuItem::linkToCrud('Status', 'fa fa-user', BlogArticleStatus::class),
            MenuItem::linkToCrud('Catégories', 'fa fa-user', BlogCategory::class),

            MenuItem::section('Hardware'),
            MenuItem::linkToCrud('name', 'fa fa-user', Component::class),

            MenuItem::linkToRoute('Homepage', 'fas fa-home', $this->generateUrl('minerband'))

            MenuItem::linkToLogout('Logout', 'fa fa-exit'),
            MenuItem::linkToExitImpersonation('Stop impersonation', 'fa fa-exit'),
        ];
        // yield MenuItem::linkToCrud('The Label', 'fas fa-list', EntityClass::class);
    }
}
