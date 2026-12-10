<?php

declare(strict_types=1);

namespace site\modules\committees;

use schema\CommitteesEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class CommitteesService
{
    public function __construct(protected DBInterface $db)
    {
    }
    /**
     * @psalm-suppress all
     * @return TableQueryMapped<CommitteesEntity>
     */
    protected function repository(int $lang): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('committees')
            ->filter('lang', $lang)
            ->where(
                'committees.hidden = 0 AND
                committees.visible_beg <= ? AND
                (committees.visible_end IS NULL OR committees.visible_end >= ?)',
                [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s') ]
            );
    }

    public function single(int $lang, int $id): ?CommitteesEntity
    {
        return $this->repository($lang)
            ->filter('committee', $id)
            ->with('committee_files', true, 'pos')
            ->with('committee_files.uploads')
            ->with('meetings')
            ->select()[0] ?? null;
    }
    /**
     * @return Collection<int,CommitteesEntity>
     */
    public function listing(int $lang): Collection
    {
        return $this->repository($lang)
            ->collection([ 'title' ]);
    }
}
