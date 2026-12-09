<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $service
 * @property ?int $iisda
 * @property ?string $url
 * @property string $name
 * @property ?string $description
 * @property ?string $section
 * @property ?string $subsection
 * @property ?string $code
 * @property int $digital
 * @property string $created
 * @property ?string $updated
 */
class ServicesEntity extends Entity
{
    protected bool $modified = false;

    public function __set(string $property, mixed $value): void
    {
        if (property_exists($this, $property)) {
            $this->{$property} = $value;
        } elseif (!$this->modified && $this->{$property} != $value) {
            $this->modified = true;
        }
        $this->__changed[$property] = $value;
    }
}
