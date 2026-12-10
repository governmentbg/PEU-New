<?php

declare(strict_types=1);

namespace site\modules\pages;

use schema\SearchIndexEntity;
use vakata\database\DBInterface;
use vakata\collection\Collection;
use webpublic\components\Site;
use vakata\database\schema\TableQueryMapped;

class SearchService
{
    public function __construct(protected DBInterface $db)
    {
    }
    /**
     * @return array{count:int,items:Collection<int,SearchIndexEntity>}
     */
    public function listing(int $lang, string $q, int $page = 1, int $perpage = 10): array
    {
        $dictionaries = [
            1 => 'bulgarian',
            2 => 'english'
        ];
        /** @var TableQueryMapped<SearchIndexEntity> $results */
        $results = $this->db->tableMapped('search_index')
            ->where(
                'tsindex @@ websearch_to_tsquery(?, ?) AND lang = ?',
                [
                    $dictionaries[$lang] ?? 'simple',
                    $q,
                    $lang
                ]
            )
            ->paginate($page, $perpage);

        return [
            'count' => $results->count(),
            'items' => $results->collection([ 'url', 'title', 'meta' ])
        ];
    }
}
