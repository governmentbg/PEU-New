<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $lang
 * @property string $code
 * @property string $name
 * @property string $local
 * @property \vakata\collection\Collection<int,SitesEntity> $sites via site_lang
 * @property \vakata\collection\Collection<int,UsersEntity> $users via user_lang
 * @property \vakata\collection\Collection<int,BannersEntity> $banners
 * @property \vakata\collection\Collection<int,CategoriesEntity> $categories
 * @property \vakata\collection\Collection<int,CfgEntity> $cfg
 * @property \vakata\collection\Collection<int,NraservicesEntity> $nraservices_lang
 * @property \vakata\collection\Collection<int,DocalendarEntity> $docalendar
 * @property \vakata\collection\Collection<int,DocregulationsEntity> $docregulations
 * @property \vakata\collection\Collection<int,DocumentsEntity> $documents
 * @property \vakata\collection\Collection<int,GalleriesEntity> $galleries
 * @property \vakata\collection\Collection<int,JobsEntity> $jobs
 * @property \vakata\collection\Collection<int,MessagesEntity> $messages
 * @property \vakata\collection\Collection<int,NewsEntity> $news
 * @property \vakata\collection\Collection<int,SearchIndexEntity> $search_index
 * @property \vakata\collection\Collection<int,TagsEntity> $tags
 * @property \vakata\collection\Collection<int,TreeDataEntity> $tree_data
 * @property \vakata\collection\Collection<int,TreeDataPubEntity> $tree_data_pub
 * @property \vakata\collection\Collection<int,VideosEntity> $videos
 * @property \vakata\collection\Collection<int,PollsEntity> $polls
 * @property \vakata\collection\Collection<int,TownsEntity> $towns
 */
class LanguagesEntity extends Entity
{
}
