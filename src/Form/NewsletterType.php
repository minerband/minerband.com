<?php

namespace App\Form;

use App\Entity\NewsletterEmails;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class NewsletterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, array(
                'label' => null,
                'required' => true,
                'attr' => array(
                    'class' => 'focus:outline-none bg-transparent text-minerband-dark rounded-r-lg p-3 w-full md:w-3/5',
                    'placeholder' => 'Votre adresse mail'
                )
            ));
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => NewsletterEmails::class,
        ]);
    }
}
