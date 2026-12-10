<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $document
 * @property int $file
 * @property int $pos
 * @property DocumentsEntity $documents
 * @property UploadsEntity $uploads
 */
class DocumentFilesEntity extends Entity
{
}
