<?php

declare(strict_types=1);

namespace MakePay\SyliusMakePayPlugin\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

final class MakePayGatewayConfigurationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('api_base_url', TextType::class, [
                'label' => 'makepay.ui.api_base_url',
                'required' => true,
            ])
            ->add('api_token', PasswordType::class, [
                'label' => 'makepay.ui.api_token',
                'required' => true,
                'always_empty' => false,
            ])
            ->add('webhook_secret', PasswordType::class, [
                'label' => 'makepay.ui.webhook_secret',
                'required' => true,
                'always_empty' => false,
            ])
        ;
    }
}
