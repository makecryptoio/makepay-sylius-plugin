<?php

declare(strict_types=1);

namespace MakePay\SyliusMakePayPlugin\Action;

use MakePay\SyliusMakePayPlugin\Client\MakePayClient;
use Payum\Core\Action\ActionInterface;
use Payum\Core\Bridge\Spl\ArrayObject;
use Payum\Core\Exception\RequestNotSupportedException;
use Payum\Core\Model\PaymentInterface;
use Payum\Core\Request\Capture;
use Payum\Core\Request\HttpRedirect;

final class CaptureAction implements ActionInterface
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
        if (isset($details['makepay_checkout_url']) && is_string($details['makepay_checkout_url'])) {
            throw new HttpRedirect($details['makepay_checkout_url']);
        }

        $checkout = $this->client->createCheckout(
            $this->config,
            (int) $payment->getTotalAmount(),
            (string) $payment->getCurrencyCode(),
            (string) $payment->getNumber(),
            'Sylius order ' . (string) $payment->getNumber(),
            [
                'sylius_payment_id' => (string) $payment->getId(),
                'sylius_payment_number' => (string) $payment->getNumber(),
            ],
        );

        $details['makepay_checkout_url'] = $checkout['checkoutUrl'];
        $details['makepay_payment_id'] = $checkout['paymentId'] ?: ($checkout['sessionId'] ?? '');
        $payment->setDetails((array) $details);

        throw new HttpRedirect($checkout['checkoutUrl']);
    }

    public function supports($request): bool
    {
        return $request instanceof Capture && $request->getModel() instanceof PaymentInterface;
    }
}
