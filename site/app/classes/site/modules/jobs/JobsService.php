<?php

declare(strict_types=1);

namespace site\modules\jobs;

use schema\JobsEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class JobsService
{
    public function __construct(protected DBInterface $db)
    {
    }

    /**
     * @psalm-suppress all
     * @return TableQueryMapped<JobsEntity>
     */
    protected function repository(int $lang): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('jobs')
            ->filter('lang', $lang)
            ->where(
                'jobs.hidden = 0 AND jobs.visible_beg <= ? 
                AND (jobs.visible_end IS NULL OR jobs.visible_end >= ?)',
                [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s') ]
            );
    }

    /**
     * @return array{count:int,items:Collection<int,JobsEntity>}
     */
    public function listing(
        int $lang,
        array $params = [],
        int $page = 1,
        int $perpage = 10
    ): array {
        $dictionaries = [
            1 => 'bulgarian',
            2 => 'english'
        ];

        $repo = $this->repository($lang)
            ->filter('status', $params['status'])
            ->limit($perpage, (max(1, $page) - 1) * $perpage, true);


        if (isset($params['year'])) {
            $repo->where('fordate BETWEEN ? AND ?', [
                $params['year'] . '-01-01',
                $params['year'] . '-12-31'
            ]);
        }
        if (isset($params['q']) && !empty($params['q'])) {
             $repo->where(
                 'tsindex @@ websearch_to_tsquery(?, ?)',
                 [
                    $dictionaries[$lang] ?? 'simple',
                    $params['q']
                 ]
             );
        }


        return [
            'count' => $repo->count(),
            'items' => $repo->collection()
        ];
    }

    public function firstYear(int $lang): string
    {
        $data = $this->repository($lang)
            ->sort('fordate')
            ->limit(1)
            ->select(['fordate']);

        if ($data) {
            return date('Y', strtotime($data[0]->fordate) ?: 0);
        }

        return date('Y');
    }
}
