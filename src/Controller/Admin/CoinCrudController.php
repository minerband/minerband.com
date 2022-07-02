<?php

namespace App\Controller\Admin;

use App\Entity\Coin;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;

class CoinCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Coin::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name'),
            AssociationField::new('algorithm'),
            AssociationField::new('pools'),
            NumberField::new('eurByHash'),
            SlugField::new('slug')->setTargetFieldName('name'),
        ];
    }
}
