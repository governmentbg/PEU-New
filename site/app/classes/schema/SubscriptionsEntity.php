<?php

declare(strict_types=1);

namespace schema;

use site\components\Page;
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
 * @property TreeDataPubEntity $page_tree_data_pub
 */
class SubscriptionsEntity extends Entity
{
    protected Page $pageInstance;
    public function setPage(Page $page): self
    {
        $this->pageInstance = $page;

        return $this;
    }
    public function getPage(): Page
    {
        return $this->pageInstance;
    }
    public function isSubscribed(): bool
    {
        return !(bool) $this->unsubscribed;
    }
}
