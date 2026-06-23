<?php

namespace App\Form;

use App\Data\PremiumPricingSettingsData;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\PercentType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PremiumPricingSettings extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('pricePerHour', MoneyType::class, [
                'label' => 'Price/hour',
                'currency' => false,
                'required' => false,
            ])
            ->add('pricePerMb', MoneyType::class, [
                'label' => 'Price/MB',
                'currency' => false,
                'required' => false,
            ])
            ->add('discountForBothPercent', PercentType::class, [
                'label' => 'Discount for Both',
                'type' => 'integer',
                'required' => false,
                'scale' => 0,
            ])
            ->add('locationCurrency', ChoiceType::class, [
                'label' => 'Location Currency Type',
                'required' => true,
                'choices' => [
                    'USD' => 'USD',
                    'CAD' => 'CAD',
                    'EUR' => 'EUR',
                    'GBP' => 'GBP',
                    'AUD' => 'AUD',
                    'NZD' => 'NZD',
                    'CHF' => 'CHF',
                    'JPY' => 'JPY',
                    'MXN' => 'MXN',
                    'OMR' => 'OMR',
                ],
            ])
            ->add('defaultFreeDailyTimeHours', NumberType::class, [
                'label' => 'Default Free Daily Time',
                'required' => false,
                'scale' => 1,
            ])
            ->add('defaultFreeBandwidthMb', NumberType::class, [
                'label' => 'Default Free Bandwidth',
                'required' => false,
                'scale' => 0,
            ])
            ->add('paymentPortalHostname', TextType::class, [
                'label' => 'Portal HTTPS Hostname',
                'required' => false,
                'attr' => ['placeholder' => 'portal.example.com'],
            ])
            ->add('paymentTlsCertificatePath', TextType::class, [
                'label' => 'TLS Certificate Path',
                'required' => false,
                'attr' => ['placeholder' => '/etc/ssl/grase/portal.crt'],
            ])
            ->add('paymentTlsPrivateKeyPath', TextType::class, [
                'label' => 'TLS Private Key Path',
                'required' => false,
                'attr' => ['placeholder' => '/etc/ssl/grase/portal.key'],
            ])
            ->add('paymentHttpsStatus', TextType::class, [
                'label' => 'Payment HTTPS Status',
                'required' => false,
                'disabled' => true,
            ])
            ->add('paymentVendor', ChoiceType::class, [
                'label' => 'Payment Vendor',
                'required' => true,
                'choices' => [
                    'None' => PremiumPricingSettingsData::PAYMENT_VENDOR_NONE,
                    'Stripe' => PremiumPricingSettingsData::PAYMENT_VENDOR_STRIPE,
                    'PayPal' => PremiumPricingSettingsData::PAYMENT_VENDOR_PAYPAL,
                    'Square' => PremiumPricingSettingsData::PAYMENT_VENDOR_SQUARE,
                    'Authorize.Net' => PremiumPricingSettingsData::PAYMENT_VENDOR_AUTHORIZE_NET,
                    'External Payment' => PremiumPricingSettingsData::PAYMENT_VENDOR_EXTERNAL,
                    'Test Success' => PremiumPricingSettingsData::PAYMENT_VENDOR_TEST_SUCCESS,
                ],
            ])
            ->add('stripePublishableKey', TextType::class, [
                'label' => 'Stripe Publishable Key',
                'required' => false,
            ])
            ->add('stripeSecretKey', TextType::class, [
                'label' => 'Stripe Secret Key',
                'required' => false,
            ])
            ->add('stripeWebhookSecret', TextType::class, [
                'label' => 'Stripe Webhook Secret',
                'required' => false,
            ])
            ->add('paypalClientId', TextType::class, [
                'label' => 'PayPal Client ID',
                'required' => false,
            ])
            ->add('paypalClientSecret', TextType::class, [
                'label' => 'PayPal Client Secret',
                'required' => false,
            ])
            ->add('squareApplicationId', TextType::class, [
                'label' => 'Square Application ID',
                'required' => false,
            ])
            ->add('squareAccessToken', TextType::class, [
                'label' => 'Square Access Token',
                'required' => false,
            ])
            ->add('squareLocationId', TextType::class, [
                'label' => 'Square Location ID',
                'required' => false,
            ])
            ->add('authorizeNetLoginId', TextType::class, [
                'label' => 'API Login ID',
                'required' => false,
            ])
            ->add('authorizeNetTransactionKey', TextType::class, [
                'label' => 'Transaction Key',
                'required' => false,
            ])
            ->add('authorizeNetSignatureKey', TextType::class, [
                'label' => 'Signature Key',
                'required' => false,
            ])
            ->add('authorizeNetPublicClientKey', TextType::class, [
                'label' => 'Public Client Key',
                'required' => false,
            ])
            ->add('authorizeNetSandbox', CheckboxType::class, [
                'label' => 'Sandbox Mode',
                'required' => false,
            ])
            ->add('externalPaymentInstructions', TextareaType::class, [
                'label' => 'Payment Instructions',
                'required' => false,
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Submit',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => PremiumPricingSettingsData::class,
        ]);
    }
}
