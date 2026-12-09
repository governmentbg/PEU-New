<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;
use vakata\files\File;
use base\components\files\Files;

/**
 * @property int $id
 * @property string $name
 * @property string $location
 * @property int $bytesize
 * @property string $uploaded
 * @property string $hash
 * @property ?string $data
 * @property ?string $settings
 * @property \vakata\collection\Collection<int,CollectionsEntity> $collections via upload_collections
 * @property \vakata\collection\Collection<int,UsersEntity> $users via upload_user
 * @property \vakata\collection\Collection<int,BannerImagesEntity> $banner_images
 * @property \vakata\collection\Collection<int,CommitteeFilesEntity> $committee_files
 * @property \vakata\collection\Collection<int,DocumentFilesEntity> $document_files
 * @property \vakata\collection\Collection<int,EventFilesEntity> $event_files
 * @property \vakata\collection\Collection<int,EventsEntity> $events
 * @property \vakata\collection\Collection<int,GalleryImagesEntity> $gallery_images
 * @property \vakata\collection\Collection<int,UsersEntity> $users_avatar
 * @property \vakata\collection\Collection<int,UploadsVersionsEntity> $uploads_versions
 * @property \vakata\collection\Collection<int,VideosEntity> $videos_file
 * @property \vakata\collection\Collection<int,VideosEntity> $videos_image
 * @property \vakata\collection\Collection<int,MeetingFilesEntity> $meeting_files
 * @property \vakata\collection\Collection<int,NewsFilesEntity> $news_files
 * @property \vakata\collection\Collection<int,NewsImagesEntity> $news_images
 * @property \vakata\collection\Collection<int,ProcurementFilesEntity> $procurement_files
 * @property \vakata\collection\Collection<int,TownImagesEntity> $town_images
 * @property \vakata\collection\Collection<int,VideoFilesEntity> $video_files
 */
class UploadsEntity extends Entity
{
    protected Files $files;
    /**
     * @param Files $files
     * @param array<string,mixed> $data
     * @param array<string,callable> $lazy
     * @param array<string,callable> $relations
     */
    public function __construct(Files $files, array $data = [], array $lazy = [], array $relations = [])
    {
        $this->files = $files;
        parent::__construct($data, $lazy, $relations);
    }
    public function file(): ?File
    {
        try {
            return $this->files->get((string)$this->id);
        } catch (\Throwable $e) {
            return null;
        }
    }
    public function link(array $query = []): string
    {
        return $this->files->toLink($this->files->get((string)$this->id), $query);
    }
}
