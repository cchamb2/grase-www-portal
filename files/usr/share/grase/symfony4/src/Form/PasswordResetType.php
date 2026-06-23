<?php

namespace App\Form;

use App\Entity\PasswordReset;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PasswordResetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $codeVisible = (bool) $options['code_visible'];
        $passwordVisible = (bool) $options['password_visible'];
        $identityLocked = (bool) $options['identity_locked'];

        $identityAttr = [];
        if ($identityLocked) {
            $identityAttr['readonly'] = 'readonly';
        }

        $builder
            ->add('username', TextType::class, [
                'label' => 'Username',
                'attr' => $identityAttr,
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email address',
                'attr' => $identityAttr,
            ]);

        if ($codeVisible) {
            $builder->add('verificationCode', TextType::class, [
                'mapped' => false,
                'label' => 'Response code',
                'required' => true,
                'attr' => [
                    'maxlength' => 6,
                    'inputmode' => 'numeric',
                ],
            ]);
        }

        if ($passwordVisible) {
            $builder
                ->add('newPassword', PasswordType::class, [
                    'mapped' => false,
                    'label' => 'Password',
                    'required' => true,
                ])
                ->add('confirmPassword', PasswordType::class, [
                    'mapped' => false,
                    'label' => 'Confirm password',
                    'required' => true,
                ]);
        }

        $builder->add('submit', SubmitType::class, [
            'label' => 'Submit',
        ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => PasswordReset::class,
            'code_visible' => false,
            'password_visible' => false,
            'identity_locked' => false,
        ]);

        $resolver->setAllowedTypes('code_visible', 'bool');
        $resolver->setAllowedTypes('password_visible', 'bool');
        $resolver->setAllowedTypes('identity_locked', 'bool');
    }
}
