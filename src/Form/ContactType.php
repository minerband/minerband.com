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
use Symfony\Contracts\Translation\TranslatorInterface;

class ContactType extends AbstractType
{

    public function __construct(
        private readonly TranslatorInterface $translator,
    )
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fullname', TextType::class, [
                'required' => true,
            ])
            ->add('email', EmailType::class, [
                'required' => true,
            ])
            ->add('subject', ChoiceType::class, [
                'required' => true,
                'choices' => [
                    $this->trans('form.choices.i_have_a_request') => 'i_have_a_request',
                    $this->trans('form.choices.i_have_an_issue') => 'i_have_an_issue',
                    $this->trans('form.choices.i_wanna_collaborate') => 'i_wanna_collaborate',
                    $this->trans('form.choices.i_wanna_dev_minerband') => 'i_wanna_dev_minerband',
                    $this->trans('form.choices.other') => 'other',
                ],
            ])
            ->add('message', TextareaType::class, [
                'required' => true,
            ])
            ->add('captcha', Recaptcha3Type::class, [
                'constraints' => new Recaptcha3(),
                'action_name' => 'contact',
                'locale' => 'fr',
            ]);;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([]);
    }

    private function trans($message): string
    {
        return $this->translator->trans($message, [], 'contact');
    }
}
