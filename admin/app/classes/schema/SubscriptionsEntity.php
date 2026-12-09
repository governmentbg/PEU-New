<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $subscription
 * @property int $subscriber
 * @property int $page
 * @property int $lang
 * @property string $created
 * @property ?string $unsubscribed
 * @property ?string $confirmed
 * @property SubscribersEntity $subscribers
 * @property TreeDataPubEntity $lang_tree_data_pub
 */
class SubscriptionsEntity extends Entity
{
}
