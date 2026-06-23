<?php

namespace App\Form;

use App\Entity\SelfRegistration;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SelfRegistrationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $mfaVisible = (bool) $options['mfa_visible'];

        $builder
            ->add('confirmPassword', PasswordType::class, [
                'mapped' => false,
                'label' => 'Password',
                'required' => !$mfaVisible,
            ])
            ->add('firstName', TextType::class, [
                'label' => 'First name',
            ])
            ->add('lastName', TextType::class, [
                'label' => 'Last name',
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email address',
            ])
            ->add('voucherUsername', TextType::class, [
                'label' => 'Voucher username',
                'required' => false,
            ])
            ->add('voucherPassword', PasswordType::class, [
                'mapped' => false,
                'label' => 'Voucher password',
                'required' => false,
            ]);

        if ($mfaVisible) {
            $builder->add('verificationCode', TextType::class, [
                'mapped' => false,
                'label' => 'Response code',
                'required' => true,
                'attr' => [
                    'maxlength' => 6,
                    'inputmode' => 'numeric',
                    'autocomplete' => 'one-time-code',
                ],
            ]);
        }

        $builder->add('submit', SubmitType::class, [
            'label' => 'Submit',
        ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => SelfRegistration::class,
            'mfa_visible' => false,
        ]);

        $resolver->setAllowedTypes('mfa_visible', 'bool');
    }
}
