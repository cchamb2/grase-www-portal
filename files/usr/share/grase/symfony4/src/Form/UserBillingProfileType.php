<?php

namespace App\Form;

use App\Entity\UserBillingProfile;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CountryType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserBillingProfileType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('addressLine1', TextType::class, [
                'label' => 'Address #1',
                'required' => false,
            ])
            ->add('addressLine2', TextType::class, [
                'label' => 'Address #2',
                'required' => false,
            ])
            ->add('city', TextType::class, [
                'label' => 'City',
                'required' => false,
            ])
            ->add('stateRegion', TextType::class, [
                'label' => 'State',
                'required' => false,
            ])
            ->add('postalCode', TextType::class, [
                'label' => 'Zip',
                'required' => false,
            ])
            ->add('country', CountryType::class, [
                'label' => 'Country',
                'required' => false,
                'placeholder' => '',
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email Address',
                'mapped' => false,
                'required' => true,
                'data' => $options['mfa_email'],
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Submit',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => UserBillingProfile::class,
            'mfa_email' => '',
        ]);

        $resolver->setAllowedTypes('mfa_email', 'string');
    }
}
