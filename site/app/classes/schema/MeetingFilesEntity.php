<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $meeting
 * @property int $file
 * @property int $pos
 * @property MeetingsEntity $meetings
 * @property UploadsEntity $uploads
 */
class MeetingFilesEntity extends Entity
{
}
