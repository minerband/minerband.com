<?php

namespace App\Form;

use App\Entity\NewsletterEmails;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class NewsletterAdvancedType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fullname', TextType::class, array(
                'label' => 'Votre prénom',
                'attr' => array(
                    'class' => 'bg-white rounded-lg focus:outline-none text-minerband-dark p-4 w-full',
                    'placeholder' => 'Votre prénom'
                )
            ))
            ->add('email', EmailType::class, array(
                'label' => 'Votre adresse mail*',
                'required' => true,
                'attr' => array(
                    'class' => 'bg-white rounded-lg focus:outline-none text-minerband-dark p-4 w-full',
                    'placeholder' => 'Votre adresse mail*'
                )
            ))
            ->add('phone', TelType::class, array(
                'label' => 'Votre numéro de téléphone',
                'attr' => array(
                    'class' => 'bg-white rounded-lg focus:outline-none text-minerband-dark p-4 w-full',
                    'placeholder' => 'Votre numéro de téléphone'
                )
            ))
            ->add('how_they_know_us', ChoiceType::class, array(
                'label' => 'Comment vous nous avez connu ?',
                'attr' => array(
                    'class' => 'bg-white rounded-lg focus:outline-none text-minerband-dark px-4 py-5 w-full',
                    'placeholder' => 'Comment vous nous avez connu ?'
                ),
                'choices' => [
                    'J\'ai une demande' => 2,
                    'J\'ai un problème' => 3,
                    'Je souhaite collaborer' => 4,
                    'Je souhaite contribuer au développement de minerband' => 5,
                    'Autre' => 1,
                ],
            ))
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => NewsletterEmails::class,
        ]);
    }
}
