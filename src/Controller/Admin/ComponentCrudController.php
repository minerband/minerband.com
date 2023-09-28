<?php

namespace App\Controller\Admin;

use App\Entity\Component;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use Vich\UploaderBundle\Form\Type\VichImageType;

class ComponentCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Component::class;
    }


    public function configureFields(string $pageName): iterable
    {
        $imageFile = TextareaField::new('imageFile')->setFormType(VichImageType::class)->setLabel('Miniature');
        $image = ImageField::new('imageName')->setBasePath('/images/default');

        $fields = [
            TextField::new('name', 'Nom'),
            AssociationField::new('brand', 'Marque'),
            AssociationField::new('chipset', 'Puce graphique'),
            IntegerField::new('priceUSD', 'Prix (en $)'),
            DateTimeField::new('productedAt', 'Date de parution'),
            IntegerField::new('freqBase', 'Freq base (en MHz)'),
            IntegerField::new('freqOc', 'Freq OC (en M²Hz)'),
            IntegerField::new('bandwidth', 'Freq mem (en MHz)'),
            IntegerField::new('memoryInterface', 'Interface mem (en bit)'),
            IntegerField::new('power', 'Conso (en W)'),
            SlugField::new('slug')->setTargetFieldName('name'),
        ];

        if ($pageName == Crud::PAGE_INDEX || $pageName == Crud::PAGE_DETAIL){
            $fields[] = $image;
        } else {
            $fields[] = $imageFile;
        }

        return $fields;
    }

}
