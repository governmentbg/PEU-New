<?php

declare(strict_types=1);

namespace site\modules\galleries;

use RuntimeException;
use schema\GalleriesEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class GalleriesService
{
    public function __construct(protected DBInterface $db)
    {
    }

    /**
     * @psalm-suppress all
     * @return TableQueryMapped<GalleriesEntity>
     */
    protected function repository(int $lang): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('galleries')
            ->filter('lang', $lang)
            ->where(
                'galleries.hidden = 0 AND
                galleries.visible_beg <= ? AND
                (galleries.visible_end IS NULL OR galleries.visible_end >= ?)',
                [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s') ]
            )
            ->with('gallery_images', true, 'pos')
            ->with('gallery_images.uploads');
    }

    public function single(int $lang, int $id, array $tags = []): ?GalleriesEntity
    {
        $repo = $this->repository($lang)
            ->filter('gallery', $id);

        if (count($tags)) {
            $repo->filter('tags.tag', $tags);
        }

        return $repo->select()[0] ?? null;
    }
    /**
     * @return array{count:int,items:Collection<int,GalleriesEntity>}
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
                'galleries.tsindex @@ websearch_to_tsquery(?, ?)',
                [ ($lang === 1 ? 'bulgarian' : 'english'), $params['term'] ]
            );
        }

        return [
            'count' => $repo->count(),
            'items' => $repo->collection([ 'title', 'fordate' ])
        ];
    }
}
