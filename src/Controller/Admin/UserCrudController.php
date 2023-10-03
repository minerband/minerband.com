<?php

namespace App\Controller\Admin;

use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ArrayField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class UserCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('username'),
            EmailField::new('email'),
            TextField::new('password')
                ->onlyWhenCreating(),
            ArrayField::new('roles'),
            BooleanField::new('isVerified'),
            TextEditorField::new('biography')
                ->hideOnIndex(),
            DateTimeField::new('createdAt')
                ->hideOnIndex(),
            DateTimeField::new('updatedAt')
                ->hideOnIndex(),
            DateTimeField::new('lastConnexionAt')
                ->hideOnForm(),
        ];
    }
}
