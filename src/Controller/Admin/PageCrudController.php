<?php

namespace App\Controller\Admin;

use App\Entity\Page;
use App\Service\Status;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class PageCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Page::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('title'),
            TextareaField::new('content')
                ->hideOnIndex(),
            ChoiceField::new('status')
                ->setPermission('ROLE_ADMIN')
                ->setChoices([
                    'Published' => Status::STATUS_PUBLISHED,
                    'Pending' => Status::STATUS_PENDING,
                    'Private' => Status::STATUS_PRIVATE,
                ])
                ->renderExpanded(),
            AssociationField::new('author')
                ->hideOnForm(),
            SlugField::new('slug')
                ->setTargetFieldName('title')
                ->hideOnIndex(),
            DateTimeField::new('created_at')
                ->hideOnForm(),
            DateTimeField::new('updated_at')
                ->hideOnForm(),
        ];
    }
}
