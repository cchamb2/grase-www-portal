<?php

namespace App\Form;

use App\Data\SelfRegistrationSettingsData;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SelfRegistrationSettings extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('enabled', CheckboxType::class, [
                'label' => 'Enable Self Registration',
                'required' => false,
            ])
            ->add('smtpHost', TextType::class, [
                'label' => 'SMTP Host',
                'required' => false,
            ])
            ->add('smtpPort', IntegerType::class, [
                'label' => 'SMTP Port',
                'required' => false,
            ])
            ->add('smtpAuthMode', ChoiceType::class, [
                'label' => 'SMTP Authentication Mode',
                'required' => true,
                'choices' => [
                    'No authentication / local relay' => SelfRegistrationSettingsData::SMTP_AUTH_MODE_NONE,
                    'SMTP username and password' => SelfRegistrationSettingsData::SMTP_AUTH_MODE_PASSWORD,
                    'Google OAuth2 / Gmail XOAUTH2' => SelfRegistrationSettingsData::SMTP_AUTH_MODE_GOOGLE_OAUTH2,
                ],
            ])
            ->add('smtpUsername', TextType::class, [
                'label' => 'SMTP Username / Gmail Address',
                'required' => false,
            ])
            ->add('smtpPassword', PasswordType::class, [
                'label' => 'SMTP Password',
                'required' => false,
                'always_empty' => false,
            ])
            ->add('googleClientId', TextType::class, [
                'label' => 'Google OAuth2 Client ID',
                'required' => false,
            ])
            ->add('googleClientSecret', PasswordType::class, [
                'label' => 'Google OAuth2 Client Secret',
                'required' => false,
                'always_empty' => false,
            ])
            ->add('googleRefreshToken', PasswordType::class, [
                'label' => 'Google OAuth2 Refresh Token',
                'required' => false,
                'always_empty' => false,
            ])
            ->add('smtpFrom', EmailType::class, [
                'label' => 'From Email Address',
                'required' => false,
            ])
            ->add('emailSubject', TextType::class, [
                'label' => 'Verification Email Subject',
                'required' => false,
            ])
            ->add('emailBody', TextareaType::class, [
                'label' => 'Verification Email Body',
                'required' => false,
                'help' => 'Use {{ code }} where the six digit code should appear.',
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Save Self Registration Settings',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => SelfRegistrationSettingsData::class,
        ]);
    }
}
