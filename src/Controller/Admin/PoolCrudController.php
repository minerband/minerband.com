<?php

namespace App\Controller\Admin;

use App\Entity\Pool;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;

class PoolCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Pool::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name'),
            DateTimeField::new('foundedAt'),
            AssociationField::new('coin'),
            SlugField::new('slug')->setTargetFieldName('name'),
        ];
    }
}
