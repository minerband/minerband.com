<?php

namespace App\Form;

use Karser\Recaptcha3Bundle\Form\Recaptcha3Type;
use Karser\Recaptcha3Bundle\Validator\Constraints\Recaptcha3;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fullname', TextType::class, array(
                'label' => 'Nom / Prénom',
                'required' => true,
                'attr' => array(
                    'id' => 'name',
                    'class' => 'w-full bg-white bg-opacity-10 rounded border border-gray-300 focus:border-white focus:bg-opacity-70 text-base outline-none text-gray-300 focus:text-gray-900 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out',
                )
            ))
            ->add('email', EmailType::class, array(
                'label' => 'Email',
                'required' => true,
                'attr' => array(
                    'class' => 'w-full bg-white bg-opacity-10 rounded border border-gray-300 focus:border-white focus:bg-opacity-70 text-base outline-none text-gray-300 focus:text-gray-900 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out',
                )
            ))
            ->add('subject', ChoiceType::class, array(
                'label' => 'Sujet',
                'required' => true,
                'attr' => array(
                    'class' => 'w-full bg-white bg-opacity-10 rounded border border-gray-300 focus:border-white focus:bg-opacity-70 text-base outline-none text-gray-300 focus:text-gray-900 p-3 leading-8 transition-colors duration-200 ease-in-out',
                ),
                'choices' => [
                    'J\'ai une demande' => 2,
                    'J\'ai un problème' => 3,
                    'Je souhaite collaborer' => 4,
                    'Je souhaite contribuer au développement de minerband' => 5,
                    'Autre' => 1,
                ],
            ))
            ->add('message', TextareaType::class, array(
                'label' => 'Message',
                'required' => true,
                'attr' => array(
                    'class' => 'w-full bg-white bg-opacity-10 rounded border border-gray-300 focus:border-white focus:bg-opacity-70 text-base outline-none text-gray-300 focus:text-gray-900 py-1 px-3 resize-y leading-6 h-36 transition-colors duration-200 ease-in-out',
                )
            ))
            ->add('captcha', Recaptcha3Type::class, [
                'constraints' => new Recaptcha3(),
                'action_name' => 'contact',
                'locale' => 'fr',
            ]);
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
