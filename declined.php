<?php

declare(strict_types=1);

/**
 * Legacy URL: send users back to the payment step with the declined message.
 */
header('Location: index.php?payment_declined=1', true, 302);
exit;
