<?php

declare(strict_types=1);

namespace site\modules\dok;

use schema\DocalendarEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class DokService
{
    public function __construct(protected DBInterface $db)
    {
    }

    /**
     * @psalm-suppress all
     * @return TableQueryMapped<DocalendarEntity>
     */
    protected function repository(int $lang): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('docalendar')
            ->with('categories_keywords')
            ->with('docregulations')
            ->filter('lang', $lang)
            ->sort('event_date')
            ->where(
                'docalendar.hidden = 0 AND docalendar.visible_beg <= ? 
                AND (docalendar.visible_end IS NULL OR docalendar.visible_end >= ?)',
                [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s') ]
            );
    }

    public function single(int $lang, int $id): ?DocalendarEntity
    {
        return $this->repository($lang)
            ->with('docregulations')
            ->filter('hidden', 0)
            ->filter('calendar', $id)
            ->select()[0] ?? null;
    }

    /**
     * @return array{count:int,items:Collection<int,DocalendarEntity>}
     */
    public function listing(
        int $lang,
        array $params = [],
        int $page = 1,
        int $perpage = 10,
        bool $json = false
    ): array {
        $repo = $this->repository($lang)
            ->limit($perpage, (max(1, $page) - 1) * $perpage, true);

        if (isset($params['year']) && isset($params['month'])) {
            $month = sprintf('%02d', (empty($params['month']) ? date('m') : $params['month']));
            $lastDay = date('t', strtotime("{$params['year']}-$month-01") ?: 0);

            $repo->where('event_date BETWEEN ? AND ?', [
                $params['year'] . '-' . $month . '-01',
                $params['year'] . '-' . $month . '-' . $lastDay
            ]);
        }
        if (isset($params['regulations'])) {
            $repo->filter('regulation', $params['regulations']);
        }
        if($json) {
            return [
                'count' => $repo->count(),
                'items' => $repo->collection(['calendar', 'name', 'event_date', 'regulation'])
            ];
        }

        return [
            'count' => $repo->count(),
            'items' => $this->groupByCalendar(
                $repo->collection(['calendar', 'name', 'event_date', 'regulation'])
            )
        ];
    }

    /**
     * @phpstan-ignore missingType.generics
     */
    public function getWidgetData(int $lang, int $limit = 20): Collection
    {
        $year  = date('Y');
        $month = sprintf('%02d', date('m'));
        $lastDay = date('t', strtotime("{$year}-$month-01") ?: 0);

        $repo = $this->repository($lang)
            ->where("event_date >= ?", [ date('Y-m-d') ])
            ->where('event_date BETWEEN ? AND ?', [
                $year . '-' . $month . '-01',
                $year . '-' . $month . '-' . $lastDay
            ])
            ->limit($limit);

        return $this->groupByCalendar(
            $repo->collection(['calendar', 'name', 'event_date', 'regulation'])
        );
    }

    /**
     * @phpstan-ignore-next-line missingType.generics
     */
    public function groupByCalendar(Collection $rows): Collection
    {
        return $rows->groupBy(function ($row) {
            return $row->regulation;
        })
        ->map(function ($subCollection) {
            return Collection::from($subCollection)->groupBy(function ($row) {
                return $row->event_date;
            });
        });
    }

    public function getRegulations(int $lang): array
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('docregulations')
            ->filter('lang', $lang)
            ->filter('hidden', 0)
            ->sort('name')
            ->collection()
            ->toArray('regulation', 'name');
    }

    public function firstYear(int $lang): string
    {
        $data = $this->repository($lang)
            ->sort('event_date')
            ->limit(1)
            ->select(['event_date']);

        if ($data) {
            return date('Y', strtotime($data[0]->event_date) ?: 0);
        }

        return date('Y');
    }
}
