<?php

declare(strict_types=1);

namespace site\modules\procurements;

use RuntimeException;
use schema\ProcurementsEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class ProcurementsService
{
    public function __construct(protected DBInterface $db)
    {
    }

    /**
     * @psalm-suppress all
     * @return TableQueryMapped<ProcurementsEntity>
     */
    protected function repository(): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('procurements')
            ->where(
                'procurements.hidden = 0 AND
                procurements.visible_beg <= ? AND
                (procurements.visible_end IS NULL OR procurements.visible_end >= ?)',
                [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s') ]
            );
    }

    public function single(int $id): ?ProcurementsEntity
    {
        return $this->repository()
            ->filter('procurement', $id)
            ->with('procurement_files', true, 'pos')
            ->with('procurement_files.uploads')
            ->with('procurement_types')[0] ?? null;
    }
    /**
     * @return array{count:int,items:Collection<int,ProcurementsEntity>}
     */
    public function listing(int $page = 1, int $perpage = 10): array
    {
        $repo = $this->repository()
            ->paginate(max(1, $page), $perpage)
            ->with('procurement_types')
            ->order('datefor DESC, procurement DESC');

        return [
            'count' => $repo->count(),
            'items' => $repo->collection([ 'title', 'datefor', 'procurement_types.name', 'status', 'description' ])
        ];
    }
}
