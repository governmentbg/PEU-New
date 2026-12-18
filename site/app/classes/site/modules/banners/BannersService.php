<?php

declare(strict_types=1);

namespace site\modules\banners;

use schema\BannersEntity;
use vakata\database\DBInterface;

class BannersService
{
    public function __construct(protected DBInterface $db)
    {
    }
    public function listing(int $id): ?BannersEntity
    {
        /**
         * @psalm-suppress all
         * @phpstan-ignore-next-line return.type
         */
        return $this->db->tableMapped('banners')
            ->filter('banner', $id)
            ->with('banner_images', true, 'pos')
            ->with('banner_images.uploads')
            ->collection()[0] ?? null;
    }
}
