<?php

namespace App\Controller\Admin;

use App\Entity\Algorithm;
use Cocur\Slugify\Slugify;
use EasyCorp\Bundle\EasyAdminBundle\Field\HiddenField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;

class AlgorithmCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Algorithm::class;
    }

    public function configureFields(string $pageName): iterable
    {
        $slugify = new Slugify();

        return [
            TextField::new('name'),
            SlugField::new('slug')->setTargetFieldName('name'),
        ];
    }   
}
