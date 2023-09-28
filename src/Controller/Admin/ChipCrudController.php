<?php

namespace App\Controller\Admin;

use App\Entity\Chipset;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use Vich\UploaderBundle\Form\Type\VichImageType;


class ChipsetCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Chipset::class;
    }

    public function configureFields(string $pageName): iterable
    {
        $imageFile = TextareaField::new('imageFile')->setFormType(VichImageType::class)->setLabel('Miniature');
        $image = ImageField::new('imageName')->setBasePath('/images/default');

        $fields = [
            TextField::new('name'),
            AssociationField::new('constructor'),
            DateTimeField::new('productedAt'),
            SlugField::new('slug')->setTargetFieldName('name'),
        ];

        if ($pageName == Crud::PAGE_INDEX || $pageName == Crud::PAGE_DETAIL) {
            $fields[] = $image;
        } else {
            $fields[] = $imageFile;
        }

        return $fields;

    }
}
