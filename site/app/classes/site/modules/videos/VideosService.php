<?php

declare(strict_types=1);

namespace site\modules\videos;

use RuntimeException;
use schema\VideosEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class VideosService
{
    public function __construct(protected DBInterface $db)
    {
    }

    /**
     * @psalm-suppress all
     * @return TableQueryMapped<VideosEntity>
     */
    protected function repository(int $lang): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('videos')
            ->filter('lang', $lang)
            ->where(
                'videos.hidden = 0 AND
                videos.visible_beg <= ? AND
                (videos.visible_end IS NULL OR videos.visible_end >= ?)',
                [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s') ]
            );
    }

    public function single(int $lang, int $id, array $tags = []): ?VideosEntity
    {
        $repo = $this->repository($lang)
            ->filter('video', $id)
            ->with('file_uploads')
            ->with('image_uploads')
            ->with('video_files', true, 'pos')
            ->with('video_files.uploads');

        if (count($tags)) {
            $repo->filter('tags.tag', $tags);
        }

        return $repo->select()[0] ?? null;
    }
    /**
     * @return array{count:int,items:Collection<int,VideosEntity>}
     */
    public function listing(
        int $lang,
        array $params = [],
        array $tags = [],
        int $page = 1,
        int $perpage = 10
    ): array {
        $repo = $this->repository($lang)
            ->limit($perpage, (max(1, $page) - 1) * $perpage, true)
            ->sort('fordate', true);

        if (count($tags)) {
            $repo->filter('tags.tag', $tags);
        }
        if (isset($params['start'])) {
            $repo->where('fordate >= ?', [ $params['start'] ]);
        }
        if (isset($params['end'])) {
            $repo->where('fordate <= ?', [ $params['end'] ]);
        }
        if (isset($params['term'])) {
            $repo->where(
                'videos.tsindex @@ websearch_to_tsquery(?, ?)',
                [ ($lang === 1 ? 'bulgarian' : 'english'), $params['term'] ]
            );
        }

        return [
            'count' => $repo->count(),
            'items' => $repo->collection([ 'title', 'fordate', 'image' ])
        ];
    }
}
