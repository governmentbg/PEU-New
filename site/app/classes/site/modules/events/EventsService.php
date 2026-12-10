<?php

declare(strict_types=1);

namespace site\modules\events;

use RuntimeException;
use schema\EventsEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class EventsService
{
    public function __construct(protected DBInterface $db)
    {
    }

    /**
     * @psalm-suppress all
     * @return TableQueryMapped<EventsEntity>
     */
    protected function repository(int $lang): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('events')
            ->filter('lang', $lang)
            ->filter('hidden', 0);
    }

    public function single(int $lang, int $id): ?EventsEntity
    {
        return $this->repository($lang)
            ->filter('event', $id)
            ->with('uploads')
            ->with('event_files', true, 'pos')
            ->with('event_files.uploads')
            ->with('galleries')
            ->with('galleries.gallery_images', true, 'pos')
            ->with('galleries.gallery_images.uploads')
            ->select()[0] ?? null;
    }
    /**
     * @return array{count:int,items:Collection<int,EventsEntity>}
     */
    public function listing(int $lang, array $params = [], int $page = 1, int $perpage = 12): array
    {
        $repo = $this->repository($lang)
            ->filter('lang', $lang)
            ->paginate(max(1, $page), $perpage)
            ->order('date_end DESC, date_start DESC, event DESC');

        if (isset($params['start'])) {
            $repo->where('? BETWEEN date_start AND date_end', [ $params['start'] ]);
        }
        if (isset($params['end'])) {
            $repo->where('? BETWEEN date_start AND date_end', [ $params['end'] ]);
        }
        if (isset($params['term'])) {
            $repo->where(
                'events.tsindex @@ websearch_to_tsquery(?, ?)',
                [ ($lang === 1 ? 'bulgarian' : 'english'), $params['term'] ]);
        }

        return [
            'count' => $repo->count(),
            'items' => $repo->collection([ 'date_start', 'date_end', 'title', 'hours' ])
        ];
    }
    /**
     * @return Collection<int,EventsEntity>
     */
    public function top(int $lang, int $limit = 2): Collection
    {
        return $this->repository($lang)
            ->limit($limit)
            ->sort('date_start', true)
            ->collection([ 'date_start', 'date_end', 'title', 'hours' ]);
    }
    public function dates(): array
    {
        return $this->db->all(
            "SELECT
                DISTINCT(
                    CAST(
                        generate_series(date_start, date_end, interval '1 day') as date
                    )
                )
            FROM
                events
            WHERE
                date_start >= ?
            ORDER BY
                1 ASC",
            [ date('Y-m-d', strtotime('-3 months')) ]
        );
    }
}
