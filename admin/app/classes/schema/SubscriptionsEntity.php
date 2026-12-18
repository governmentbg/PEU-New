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
 * @property ?string $confirmed
 * @property ?string $unsubscribed
 * @property SubscribersEntity $subscribers
 * @property TreeDataPubEntity $page_tree_data_pub
 */
class SubscriptionsEntity extends Entity
{
}
