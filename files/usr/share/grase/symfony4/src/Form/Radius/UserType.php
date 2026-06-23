<?php

namespace App\Form\Radius;

use App\Entity\Radius\Group;
use App\Entity\UpdateUserData;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $disableEditUsername = true;
        $passwordPlaceholder = 'grase.form.user.change_password_placeholder';
        $submitButtonLabel = 'grase.form.user.submit.update';
        $passwordRequired = false;

        if ($options['create']) {
            $disableEditUsername = false;
            $passwordPlaceholder = 'grase.form.user.password_placeholder';
            $submitButtonLabel = 'grase.form.user.submit.create';
            $passwordRequired = true;
        }

        $builder
            ->add('username', TextType::class, [
                'disabled' => $disableEditUsername,
            ])
            ->add('password', TextType::class, [
                'attr'     => ['placeholder' => $passwordPlaceholder],
                'required' => $passwordRequired,
            ])
            ->add('firstName', TextType::class, [
                'label' => 'First Name',
                'mapped' => false,
                'required' => false,
                'data' => $options['profile_first_name'],
            ])
            ->add('lastName', TextType::class, [
                'label' => 'Last Name',
                'mapped' => false,
                'required' => false,
                'data' => $options['profile_last_name'],
            ])
            ->add('primaryGroup', EntityType::class, [
                'class'        => Group::class,
                'choice_label' => 'name',
                'choice_value' => 'name',
                'label'        => 'grase.form.user.group.label',
                'help'         => 'grase.form.user.group.help',
            ])
            ->add('lockMessage', TextType::class, [
                'label'    => 'grase.form.user.lockReason.label',
                'help'     => 'grase.form.user.lockReason.help',
                'required' => false,
            ])
            ->add('dataLimit', DataLimitType::class, [
                'label'  => 'grase.form.user.datalimit.title',
                'create' => $options['create'],
            ])
            ->add('timeLimit', TimeLimitType::class, [
                'label'  => 'grase.form.user.timelimit.title',
                'create' => $options['create'],
            ])
            ->add('save', SubmitType::class, ['label' => $submitButtonLabel]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => UpdateUserData::class,
            'create' => false,
            'profile_first_name' => '',
            'profile_last_name' => '',
        ]);

        $resolver->setRequired('create');
        $resolver->setAllowedTypes('create', 'boolean');
        $resolver->setAllowedTypes('profile_first_name', 'string');
        $resolver->setAllowedTypes('profile_last_name', 'string');
    }
}
