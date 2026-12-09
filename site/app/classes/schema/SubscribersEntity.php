<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $subscriber
 * @property string $mail
 * @property \vakata\collection\Collection<int,SubscriptionsEntity> $subscriptions
 */
class SubscribersEntity extends Entity
{
}
