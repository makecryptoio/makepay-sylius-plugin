# Sylius Contract

## Gateway Factory

The plugin registers a `makepay` Payum gateway factory and a matching Sylius gateway configuration form type.

Required configuration:

- `api_base_url`
- `api_token`
- `webhook_secret`

## Capture

Capture creates a MakePay checkout session with:

- Sylius payment amount in minor units;
- payment currency;
- payment number as external ID;
- payment ID and payment number metadata.

The customer is redirected to the returned MakePay checkout URL.

## Status

Status action maps MakePay payment status to Payum captured, failed, pending, or new states.
