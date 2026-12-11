<?php

declare(strict_types=1);

namespace site\modules\directorates;

use schema\DirectoratesEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class DirectoratesService
{
    public function __construct(protected DBInterface $db)
    {
    }
    /**
     * @psalm-suppress all
     * @return TableQueryMapped<DirectoratesEntity>
     */
    protected function repository(): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('directorates')
            ->filter('hidden', 0);
    }
    public function single(int $id): ?DirectoratesEntity
    {
        return $this->repository()
            ->filter('directorate', $id)
            ->select()[0] ?? null;
    }
    /**
     * @return Collection<int,DirectoratesEntity>
     */
    public function listing(): Collection
    {
        return $this->repository()
            ->order('directorate DESC')
            ->collection([ 'title' ]);
    }
}
