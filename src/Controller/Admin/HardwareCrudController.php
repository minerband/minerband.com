<?php

namespace App\Controller\Admin;

use App\Entity\Hardware;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use Vich\UploaderBundle\Form\Type\VichImageType;

class HardwareCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Hardware::class;
    }


    public function configureFields(string $pageName): iterable
    {
        $imageFile = TextareaField::new('imageFile')
            ->setFormType(VichImageType::class)
            ->setLabel('Miniature');
        $image = ImageField::new('imageName')
            ->setBasePath('/images/hardware');

        $fields = [
            TextField::new('name', 'Nom'),
            AssociationField::new('brand', 'Marque'),
            AssociationField::new('chipset', 'Chipset'),
            NumberField::new('priceUSD', '$'),
            DateTimeField::new('productedAt', 'Date'),
            IntegerField::new('freqBase', 'Freq base'),
            IntegerField::new('freqOc', 'Freq OC'),
            IntegerField::new('bandwidth', 'Freq mem'),
            IntegerField::new('memoryInterface', 'Bits'),
            IntegerField::new('power', 'Watt'),
            SlugField::new('slug')
                ->setTargetFieldName('name')
                ->hideOnIndex(),
            DateTimeField::new('createdAt')
                ->hideOnIndex()
                ->hideWhenCreating(),
        ];

        if ($pageName == Crud::PAGE_INDEX || $pageName == Crud::PAGE_DETAIL) {
            $fields[] = $image;
        } else {
            $fields[] = $imageFile;
        }

        return $fields;
    }

}
