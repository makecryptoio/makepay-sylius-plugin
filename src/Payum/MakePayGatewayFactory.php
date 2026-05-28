<?php

declare(strict_types=1);

namespace MakePay\SyliusMakePayPlugin\Payum;

use MakePay\SyliusMakePayPlugin\Action\CaptureAction;
use MakePay\SyliusMakePayPlugin\Action\StatusAction;
use MakePay\SyliusMakePayPlugin\Client\MakePayClient;
use Payum\Core\Bridge\Spl\ArrayObject;
use Payum\Core\GatewayFactory;

final class MakePayGatewayFactory extends GatewayFactory
{
    protected function populateConfig(ArrayObject $config): void
    {
        $client = new MakePayClient();

        $config->defaults([
            'payum.factory_name' => 'makepay',
            'payum.factory_title' => 'MakePay',
            'payum.action.capture' => new CaptureAction($client, (array) $config),
            'payum.action.status' => new StatusAction($client, (array) $config),
        ]);

        $config->defaults([
            'api_base_url' => 'https://api.makepay.io',
            'api_token' => '',
            'webhook_secret' => '',
        ]);
    }
}
