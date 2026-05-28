<?php

declare(strict_types=1);

namespace MakePay\SyliusMakePayPlugin\Action;

use MakePay\SyliusMakePayPlugin\Client\MakePayClient;
use Payum\Core\Action\ActionInterface;
use Payum\Core\Bridge\Spl\ArrayObject;
use Payum\Core\Exception\RequestNotSupportedException;
use Payum\Core\Model\PaymentInterface;
use Payum\Core\Request\GetStatusInterface;

final class StatusAction implements ActionInterface
{
    /** @param array<string, mixed> $config */
    public function __construct(private readonly MakePayClient $client, private readonly array $config)
    {
    }

    public function execute($request): void
    {
        RequestNotSupportedException::assertSupports($this, $request);

        $payment = $request->getModel();
        \assert($payment instanceof PaymentInterface);

        $details = ArrayObject::ensureArrayObject($payment->getDetails());
        $paymentId = (string) ($details['makepay_payment_id'] ?? '');
        if ($paymentId === '') {
            $request->markNew();
            return;
        }

        $status = strtolower($this->client->getPaymentStatus($this->config, $paymentId)['status']);
        if (in_array($status, ['paid', 'succeeded', 'completed', 'complete'], true)) {
            $request->markCaptured();
            return;
        }

        if (in_array($status, ['failed', 'expired', 'canceled', 'cancelled'], true)) {
            $request->markFailed();
            return;
        }

        $request->markPending();
    }

    public function supports($request): bool
    {
        return $request instanceof GetStatusInterface && $request->getModel() instanceof PaymentInterface;
    }
}
