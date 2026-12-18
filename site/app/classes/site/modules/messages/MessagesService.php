<?php

declare(strict_types=1);

namespace site\modules\messages;

use schema\MessagesEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class MessagesService
{
    public function __construct(protected DBInterface $db)
    {
    }
    /**
     * @psalm-suppress all
     * @return TableQueryMapped<MessagesEntity>
     */
    protected function repository(int $lang): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('messages')
            ->filter('lang', $lang)
            ->where(
                'messages.hidden = 0 AND
                messages.visible_beg <= ? AND
                (messages.visible_end IS NULL OR messages.visible_end >= ?)',
                [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s') ]
            );
    }

    public function single(int $lang, int $id): ?MessagesEntity
    {
        return $this->repository($lang)
            ->filter('message', $id)
            ->select()[0] ?? null;
    }
    /**
     * @return array{count:int,items:Collection<int,MessagesEntity>}
     */
    public function listing(
        int $lang,
        array $params = [],
        int $page = 1,
        int $perpage = 10
    ): array {
        $repo = $this->repository($lang)
            ->paginate(max(1, $page), $perpage)
            ->order('fordate DESC, message DESC');

        if (isset($params['start'])) {
            $repo->where('fordate >= ?', [ $params['start'] ]);
        }
        if (isset($params['end'])) {
            $repo->where('fordate <= ?', [ $params['end'] ]);
        }
        if (isset($params['term'])) {
            $repo->where(
                'messages.tsindex @@ websearch_to_tsquery(?, ?)',
                [ ($lang === 1 ? 'bulgarian' : 'english'), $params['term'] ]
            );
        }

        return [
            'count' => $repo->count(),
            'items' => $repo->collection([ 'title', 'fordate' ])
        ];
    }
    public function top(int $lang): ?MessagesEntity
    {
        return $this->repository($lang)
            ->filter('top', 1)
            ->filter('lang', $lang)
            ->limit(1)
            ->select()[0] ?? null;
    }
}
