<?php

namespace App\Form;

use App\Form\Plugins\HardwareAutocompleteField;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;

class ComparatorInputFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('hardware', HardwareAutocompleteField::class);
    }
}
