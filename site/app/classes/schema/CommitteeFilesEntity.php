<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $committee
 * @property int $file
 * @property int $pos
 * @property CommitteesEntity $committees
 * @property UploadsEntity $uploads
 */
class CommitteeFilesEntity extends Entity
{
}
