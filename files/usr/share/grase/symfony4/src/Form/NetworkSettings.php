<?php

namespace App\Form;

use App\Data\NetworkSettingsData;
use App\Util\GraseUtil;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\CallbackTransformer;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Form for Network Settings
 */
class NetworkSettings extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $lanNicChoices = array_combine(array_keys($options['lan_nics']), array_keys($options['lan_nics']));
        $wanNicChoices = array_combine(array_keys($options['wan_nics']), array_keys($options['wan_nics']));

        $builder
            ->add('wanNetworkInterface', ChoiceType::class, [
                'label' => 'grase.form.network-settings.wan-nic',
                'choices' => $wanNicChoices,
            ])
            ->add('lanNetworkInterface', ChoiceType::class, [
                'label' => 'grase.form.network-settings.lan-nic',
                'choices' => $lanNicChoices,
            ])
            ->add('wanIpAddress', TextType::class, [
                'label' => 'WAN IP',
            ])
            ->add('lanIpAddress', TextType::class, [
                'label' => 'LAN IP',
            ])
            ->add('wanNetworkMask', TextType::class, [
                'label' => 'WAN Subnet',
            ])
            ->add('lanNetworkMask', TextType::class, [
                'label' => 'LAN Subnet',
            ])
            ->add('wanGateway', TextType::class, [
                'label' => 'Gateway',
            ])
            ->add('dnsServer1', TextType::class, [
                'label' => 'DNS #1',
            ])
            ->add('dnsServer2', TextType::class, [
                'label' => 'DNS #2',
                'required' => false,
            ])
            ->add('bogusNxDomains', CollectionType::class, [
                'entry_type' => TextType::class,
                'entry_options' => ['label' => false],
                'label' => 'grase.form.network-settings.bogus-nx-domains',
                'allow_add' => true,
                'allow_delete' => true,
                'delete_empty' => true,
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Submit',
            ])
            ->add('cancel', SubmitType::class, [
                'label' => 'Cancel',
                'validate' => false,
            ]);

        $builder->get('wanNetworkMask')
            ->addModelTransformer(new CallbackTransformer(
                function ($value) {
                    return $value;
                },
                \Closure::fromCallable([GraseUtil::class, 'transformSubnetMask'])
            ));

        $builder->get('lanNetworkMask')
            ->addModelTransformer(new CallbackTransformer(
                function ($value) {
                    return $value;
                },
                \Closure::fromCallable([GraseUtil::class, 'transformSubnetMask'])
            ));
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(
            [
                'data_class' => NetworkSettingsData::class,
                'lan_nics' => [],
                'wan_nics' => [],
            ]
        );
    }
}
