<?php

namespace App\Controller\Admin;

use App\Entity\BlogArticleComment;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

class BlogArticleCommentCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return BlogArticleComment::class;
    }

    /*
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id'),
            TextField::new('title'),
            TextEditorField::new('description'),
        ];
    }
    */
}
