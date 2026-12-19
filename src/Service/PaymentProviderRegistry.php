<?php

namespace Wexample\SymfonyRemotePayment\Service;

use Wexample\SymfonyRemote\Class\AbstractCapabilityRegistry;
use Wexample\SymfonyRemotePayment\Interface\BalanceReaderInterface;
use Wexample\SymfonyRemotePayment\Interface\BrowserConfirmationInterface;
use Wexample\SymfonyRemotePayment\Interface\PaymentGatewayInterface;
use Wexample\SymfonyRemotePayment\Interface\PaymentProviderInterface;
use Wexample\SymfonyRemotePayment\Interface\WebhookParserInterface;

/**
 * Every provider capability the application has, found by name or by method.
 * A provider may offer one capability only: a bank that only lets its account
 * be read is a BalanceReaderInterface and nothing else.
 *
 * @extends AbstractCapabilityRegistry<PaymentProviderInterface>
 */
class PaymentProviderRegistry extends AbstractCapabilityRegistry
{
    public function getGateway(string $name): PaymentGatewayInterface
    {
        return $this->get($name, PaymentGatewayInterface::class);
    }

    public function findGatewayForMethod(string $method): ?PaymentGatewayInterface
    {
        foreach ($this->all(PaymentGatewayInterface::class) as $gateway) {
            if ($gateway->supports($method)) {
                return $gateway;
            }
        }

        return null;
    }

    public function getWebhookParser(string $name): WebhookParserInterface
    {
        return $this->get($name, WebhookParserInterface::class);
    }

    /**
     * Null for a provider unknown or notifying nothing: what its webhook route answers 404 to.
     */
    public function findWebhookParser(string $name): ?WebhookParserInterface
    {
        return $this->find($name, WebhookParserInterface::class);
    }

    public function getBalanceReader(string $name): BalanceReaderInterface
    {
        return $this->get($name, BalanceReaderInterface::class);
    }

    /**
     * The provider confirming its payments in the browser, or null for one
     * that does not — whose payer is redirected, or pays by hand.
     */
    public function findBrowserConfirmation(string $name): ?BrowserConfirmationInterface
    {
        return $this->find($name, BrowserConfirmationInterface::class);
    }

    /**
     * @return array<string, BalanceReaderInterface>
     */
    public function getBalanceReaders(): array
    {
        return $this->all(BalanceReaderInterface::class);
    }

    /**
     * @return array<string, PaymentGatewayInterface>
     */
    public function getGateways(): array
    {
        return $this->all(PaymentGatewayInterface::class);
    }

    protected function getProviderLabel(): string
    {
        return 'payment provider';
    }
}
