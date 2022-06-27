<?php

namespace App\Controller\Admin;

use App\Entity\Constructor;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

class ConstructorCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Constructor::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name'),
            TextEditorField::new('description'),
            SlugField::new('slug')->setTargetFieldName('name'),
        ];
    }

}
