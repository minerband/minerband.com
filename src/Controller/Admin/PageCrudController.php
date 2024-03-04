<?php

namespace App\Controller\Admin;

use App\Entity\Page;
use App\Service\Status;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use FOS\CKEditorBundle\Form\Type\CKEditorType;

class PageCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Page::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('title'),
            TextEditorField::new('content', 'Contenu')
                ->hideOnIndex()
                ->setFormType(CKEditorType::class),
            ChoiceField::new('status')
                ->setPermission('ROLE_ADMIN')
                ->setChoices([
                    'Published' => Status::STATUS_PUBLISHED,
                    'Pending' => Status::STATUS_PENDING,
                    'Private' => Status::STATUS_PRIVATE,
                ])
                ->renderExpanded(),
            AssociationField::new('author')
                ->hideOnForm(),
            SlugField::new('slug')
                ->setTargetFieldName('title')
                ->hideOnIndex(),
            DateTimeField::new('createdAt')
                ->hideOnIndex()
                ->hideWhenCreating(),
            DateTimeField::new('updatedAt')
                ->hideOnIndex()
                ->hideWhenCreating(),
        ];
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->addFormTheme('@FOSCKEditor/Form/ckeditor_widget.html.twig')
            ->setDefaultSort(['createdAt' => 'DESC']);
    }
}
