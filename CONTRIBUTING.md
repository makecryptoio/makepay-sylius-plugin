# Contributing

Before opening a pull request:

1. Run `composer validate --strict`.
2. Run `php scripts/lint.php`.
3. Test inside a Sylius 2.x application for gateway behavior changes.
4. Keep MakePay credentials server-side.
5. Update docs when gateway config, capture behavior, or webhook handling changes.
