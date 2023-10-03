<?php

namespace App\Controller\Admin;

use App\Entity\Coin;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use Vich\UploaderBundle\Form\Type\VichImageType;

class CoinCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Coin::class;
    }

    public function configureFields(string $pageName): iterable
    {
        $imageFile = TextareaField::new('imageFile')
            ->setFormType(VichImageType::class)
            ->setLabel('Miniature');
        $image = ImageField::new('imageName')
            ->setBasePath('/images/coins');

        $fields = [
            TextField::new('name'),
            AssociationField::new('algorithms'),
            AssociationField::new('pools'),
            NumberField::new('usdPerHash'),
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
