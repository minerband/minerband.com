<?php

namespace App\Controller\Admin;

use App\Entity\Benchmark;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;

class BenchmarkCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Benchmark::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')
                ->onlyOnDetail(),
            AssociationField::new('user'),
            IntegerField::new('hash'),
            AssociationField::new('hardwares'),
            AssociationField::new('coin'),
            AssociationField::new('pool'),
            DateTimeField::new('createdAt')
                ->hideWhenCreating(),
        ];
    }
}
