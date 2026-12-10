<?php

declare(strict_types=1);

namespace site\modules\services;

use schema\ServicesEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class ServicesService
{
    public function __construct(protected DBInterface $db)
    {
    }
    /**
     * @psalm-suppress all
     * @return TableQueryMapped<ServicesEntity>
     */
    protected function repository(): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('services');
    }
    /**
     * @return Collection<int|string,array<ServicesEntity>>
     */
    public function listing(bool $digital): Collection
    {
        $repo = $this->repository();

        if ($digital) {
            $repo->filter('digital', 1);
        }

        return $repo->collection()
            ->groupBy('subsection');
    }
}
