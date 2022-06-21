<?php

namespace App\Controller\Admin;

use App\Entity\BlogArticle;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class BlogArticleCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return BlogArticle::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('title'),
            AssociationField::new('blogArticleStatus', 'BlogArticleStatus'),
            TextEditorField::new('content'),
            AssociationField::new('category'),
            AssociationField::new('author', 'User'),
            DateTimeField::new('created_at')->setValue(new \DateTime),
            DateTimeField::new('updated_at')->setValue(new \DateTime),
            TextField::new('image_name'),
        ];
    }
}
