<?php

namespace Wexample\SymfonyRemotePayment\Interface;

use Wexample\SymfonyRemote\Interface\CapabilityProviderInterface;

/**
 * What every provider capability shares: a name, unique among providers ("stripe").
 */
interface PaymentProviderInterface extends CapabilityProviderInterface
{
}
