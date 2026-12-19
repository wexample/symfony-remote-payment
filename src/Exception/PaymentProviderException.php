<?php

namespace Wexample\SymfonyRemotePayment\Exception;

/**
 * A provider refused or failed a call. The message is safe to log, not to show.
 *
 * The family's own, not php-remote's RemoteException: it is raised alike by a
 * provider that is no remote — a fake one, a transfer paid by hand —, which
 * has no key among the remotes to carry.
 */
class PaymentProviderException extends \RuntimeException
{
}
