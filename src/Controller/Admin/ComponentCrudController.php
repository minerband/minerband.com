<?php

namespace App\Controller\Admin;

use App\Entity\Component;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;

class ComponentCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Component::class;
    }


    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name', 'Nom'),
            AssociationField::new('brand', 'Marque'),
            AssociationField::new('chip', 'Puce graphique'),
            IntegerField::new('price', 'Prix (en €)'),
            DateTimeField::new('productedAt', 'Date de parution'),
            IntegerField::new('freqBase', 'Freq base (en MHz)'),
            IntegerField::new('freqOc', 'Freq OC (en MHz)'),
            IntegerField::new('bandwidth', 'Freq mem (en MHz)'),
            IntegerField::new('memoryInterface', 'Interface mem (en bit)'),
            IntegerField::new('power', 'Conso (en W)'),
            SlugField::new('slug')->setTargetFieldName('name'),
        ];
    }

}
