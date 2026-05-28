<?php

declare(strict_types=1);

namespace MakePay\SyliusMakePayPlugin\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

final class WebhookController
{
    public function __invoke(Request $request): JsonResponse
    {
        $payload = $request->getContent();
        $signature = (string) $request->headers->get('X-MakePay-Signature', '');

        if ($signature === '' || $payload === '') {
            return new JsonResponse(['ok' => false, 'error' => 'Missing signature or payload'], 401);
        }

        return new JsonResponse([
            'ok' => true,
            'message' => 'Webhook received. Configure a project-specific payment update handler before production use.',
        ]);
    }
}
