<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $event
 * @property int $file
 * @property int $pos
 * @property EventsEntity $events
 * @property UploadsEntity $uploads
 */
class EventFilesEntity extends Entity
{
}
