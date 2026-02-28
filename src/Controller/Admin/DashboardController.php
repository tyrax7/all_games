<?php

namespace App\Controller\Admin;

use App\Entity\Editor;
use App\Entity\Game;
use App\Entity\Genre;
use App\Entity\Review;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()->setTitle('AllGames');
    }
    private AdminUrlGenerator $adminUrlGenerator;

public function __construct(AdminUrlGenerator $adminUrlGenerator)
{
    $this->adminUrlGenerator = $adminUrlGenerator;
}

public function configureMenuItems(): iterable
{
    yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
    yield MenuItem::linkToUrl('Editor', 'fas fa-list', $this->adminUrlGenerator->setController(EditorCrudController::class)->generateUrl());
    yield MenuItem::linkToUrl('Game', 'fas fa-gamepad', $this->adminUrlGenerator->setController(GameCrudController::class)->generateUrl());
    yield MenuItem::linkToUrl('Genre', 'fas fa-tags', $this->adminUrlGenerator->setController(GenreCrudController::class)->generateUrl());
    yield MenuItem::linkToUrl('User', 'fas fa-user', $this->adminUrlGenerator->setController(UserCrudController::class)->generateUrl());
    yield MenuItem::linkToUrl('Review', 'fas fa-star', $this->adminUrlGenerator->setController(ReviewCrudController::class)->generateUrl());
}
}