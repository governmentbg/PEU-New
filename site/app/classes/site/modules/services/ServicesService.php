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
     * @return array{count:int,items:Collection<int,ServicesEntity>}
     */
    public function listing(
        bool $digital,
        array $params = [],
        int $page = 1,
        int $perpage = 10
    ): array
    {
        $repo = $this->repository()
            ->paginate(max(1, $page), $perpage)
            ->order('service ASC');

        if ($digital) {
            $repo->filter('digital', 1);
        }

        if (isset($params['term'])) {
            $repo->where(
                'services.tsindex @@ websearch_to_tsquery(?, ?)',
                [ 'bulgarian', $params['term'] ]);
        }

        return [
            'count' => $repo->count(),
            'items' => $repo->collection([ 'iisda', 'name', 'description', 'updated', 'url' ])
        ];
    }
}
