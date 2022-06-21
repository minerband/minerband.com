<?php

namespace App\Controller\Admin;

use App\Entity\BlogArticleComment;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class BlogArticleCommentCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return BlogArticleComment::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextEditorField::new('content'),
            AssociationField::new('blogArticle', 'Blog Article'),
            AssociationField::new('author'),
            DateTimeField::new('created_at')->setValue(new \DateTime),
            DateTimeField::new('updated_at')->setValue(new \DateTime),
        ];
    }
}
