<?php

namespace App\Form\Ticket;

use App\Entity\Radius\Group;
use App\Form\Radius\DataLimitType;
use App\Form\Radius\TimeLimitType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TicketBatchType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('numberOfTickets', IntegerType::class, [
                'label' => 'Number of Tickets',
                'attr' => [
                    'min' => 1,
                    'max' => 1000,
                ],
            ])
            ->add('group', EntityType::class, [
                'class' => Group::class,
                'choice_label' => 'name',
                'label' => 'Group',
            ])
            ->add('comment', TextType::class, [
                'label' => 'Comment',
                'required' => false,
            ])
            ->add('dataLimit', DataLimitType::class, [
                'label' => 'Data Limit',
                'create' => true,
            ])
            ->add('timeLimit', TimeLimitType::class, [
                'label' => 'Time Limit',
                'create' => true,
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Create Tickets',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => TicketBatchData::class,
        ]);
    }
}
