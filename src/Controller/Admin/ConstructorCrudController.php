<?php

namespace App\Controller\Admin;

use App\Entity\Constructor;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use Vich\UploaderBundle\Form\Type\VichImageType;

class ConstructorCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Constructor::class;
    }

    public function configureFields(string $pageName): iterable
    {
        $imageFile = TextareaField::new('logoFile')
            ->setFormType(VichImageType::class)
            ->setLabel('Miniature');
        $image = ImageField::new('logoName')
            ->setBasePath('/images/constructors');

        $fields = [
            TextField::new('name'),
            TextEditorField::new('description')
                ->hideOnIndex(),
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
