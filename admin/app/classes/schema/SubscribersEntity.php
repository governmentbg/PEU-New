<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;
use vakata\collection\Collection;

/**
 * @property int $subscriber
 * @property string $mail
 * @property \vakata\collection\Collection<int,SubscriptionsEntity> $subscriptions
 */
class SubscribersEntity extends Entity
{
    public function getSubs(): array
    {
        return Collection::from($this->subscriptions)
            ->map(function (SubscriptionsEntity $item) {
                return [
                    'subscription'  => $item->subscription,
                    'title'         => $item->lang_tree_data_pub->title . ' (' . $item->lang_tree_data_pub->languages->name . ')',
                    'created'       => $item->created,
                    'unsubscribed'  => $item->unsubscribed,
                    'confirmed'     => $item->confirmed
                ];
            })
            ->toArray();
    }
    public function findSubscriptionByID(int $id): ?SubscriptionsEntity
    {
        return Collection::from($this->subscriptions)
            ->find(function (SubscriptionsEntity $item) use ($id): bool {
                return (int) $item->subscription === $id;
            });
    }
}
