<?php

declare(strict_types=1);

namespace site\modules\nraservices;

use schema\NraservicesEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class NraservicesService
{
    public function __construct(protected DBInterface $db)
    {
    }

    /**
     * @psalm-suppress all
     * @return TableQueryMapped<NraservicesEntity>
     */
    protected function repository(int $lang): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('nraservices')
            ->filter('lang', $lang)
            ->filter('hidden', 0);
    }

    /**
     * @return Collection<int,NraservicesEntity>
     */
    public function listing(
        int $lang
    ): Collection {
        return $this->repository($lang)
            ->sort('title', false)
            ->collection();
    }
}
