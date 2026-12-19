<?php

namespace Wexample\SymfonyRemotePayment\Exception;

use Wexample\PhpRemote\Interface\RemoteNotConfiguredExceptionInterface;

/**
 * A provider asked for what its missing key would give: not an outage, a
 * configuration left empty — what php-remote's guard passes over without
 * reporting anything.
 */
class PaymentProviderNotConfiguredException extends PaymentProviderException implements RemoteNotConfiguredExceptionInterface
{
}
