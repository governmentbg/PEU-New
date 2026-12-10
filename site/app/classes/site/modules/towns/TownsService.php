<?php

declare(strict_types=1);

namespace site\modules\towns;

use schema\TownsEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class TownsService
{
    public function __construct(protected DBInterface $db)
    {
    }
    /**
     * @psalm-suppress all
     * @return TableQueryMapped<TownsEntity>
     */
    protected function repository(int $lang): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('towns')
            ->filter('lang', $lang)
            ->filter('hidden', 0);
    }
    public function single(int $lang, int $id): ?TownsEntity
    {
        return $this->repository($lang)
            ->filter('town', $id)
            ->with('town_images', true, 'pos')
            ->with('town_images.uploads')
            ->select()[0] ?? null;
    }
    /**
     * @return Collection<int,TownsEntity>
     */
    public function listing(int $lang): Collection
    {
        return $this->repository($lang)
            ->order('main DESC, name ASC')
            ->collection([ 'name', 'coordinates', 'phones', 'mails' ]);
    }
}
