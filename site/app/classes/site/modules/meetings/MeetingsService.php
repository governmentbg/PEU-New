<?php

declare(strict_types=1);

namespace site\modules\meetings;

use schema\MeetingsEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class MeetingsService
{
    public function __construct(protected DBInterface $db)
    {
    }
    /**
     * @psalm-suppress all
     * @return TableQueryMapped<MeetingsEntity>
     */
    protected function repository(int $lang, int $type): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('meetings')
            ->filter('lang', $lang)
            ->filter('type', $type)
            ->where(
                'meetings.hidden = 0 AND
                meetings.visible_beg <= ? AND
                (meetings.visible_end IS NULL OR meetings.visible_end >= ?)',
                [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s') ]
            );
    }

    public function single(int $lang, int $id, int $type): ?MeetingsEntity
    {
        return $this->repository($lang, $type)
            ->filter('meeting', $id)
            ->with('meeting_files', true, 'pos')
            ->with('meeting_files.uploads')
            ->select()[0] ?? null;
    }
    /**
     * @return array{count:int,items:Collection<int,MeetingsEntity>}
     */
    public function listing(
        int $lang,
        int $type,
        array $params = [],
        int $page = 1,
        int $perpage = 10
    ): array
    {
        $repo = $this->repository($lang, $type)
            ->paginate(max(1, $page), $perpage)
            ->order('datefor DESC, meeting DESC');

        if (isset($params['start'])) {
            $repo->where('datefor >= ?', [ $params['start'] ]);
        }
        if (isset($params['end'])) {
            $repo->where('datefor <= ?', [ $params['end'] ]);
        }
        if (isset($params['term'])) {
            $repo->where(
                'meetings.tsindex @@ websearch_to_tsquery(?, ?)',
                [ ($lang === 1 ? 'bulgarian' : 'english'), $params['term'] ]);
        }

        return [
            'count' => $repo->count(),
            'items' => $repo->collection([ 'title', 'datefor' ])
        ];
    }
}
