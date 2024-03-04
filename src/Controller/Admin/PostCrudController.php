<?php

namespace App\Controller\Admin;

use App\Entity\Post;
use App\Service\Status;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use FOS\CKEditorBundle\Form\Type\CKEditorType;
use Vich\UploaderBundle\Form\Type\VichImageType;

class PostCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Post::class;
    }

    public function configureFields(string $pageName): iterable
    {
        $imageFile = TextareaField::new('imageFile')
            ->setFormType(VichImageType::class)
            ->setLabel('Miniature');
        $image = ImageField::new('imageName')
            ->setBasePath('/images/posts');

        $fields = [
            TextField::new('title'),
            TextEditorField::new('content', 'Contenu')
                ->hideOnIndex()
                ->setFormType(CKEditorType::class),
            AssociationField::new('categories')
                ->hideOnIndex(),
            AssociationField::new('authors')
                ->hideOnIndex(),
            ChoiceField::new('status')
                ->setChoices([
                    'Publié' => Status::STATUS_PUBLISHED,
                    'En attente' => Status::STATUS_PENDING,
                    'Privé' => Status::STATUS_PRIVATE,
                ])
                ->renderExpanded()
                ->allowMultipleChoices(false)
                ->setValue(Status::STATUS_PENDING),
            SlugField::new('slug')
                ->setTargetFieldName('title'),
            DateTimeField::new('createdAt')
                ->hideOnForm(),
        ];

        if ($pageName == Crud::PAGE_INDEX || $pageName == Crud::PAGE_DETAIL) {
            $fields[] = $image;
        } else {
            $fields[] = $imageFile;

        }

        return $fields;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->addFormTheme('@FOSCKEditor/Form/ckeditor_widget.html.twig')
            ->setDefaultSort(['createdAt' => 'DESC']);
    }
}
