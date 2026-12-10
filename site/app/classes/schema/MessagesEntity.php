<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $message
 * @property int $lang
 * @property string $fordate
 * @property string $title
 * @property string $content
 * @property int $hidden
 * @property string $visible_beg
 * @property ?string $visible_end
 * @property string $created
 * @property ?string $updated
 * @property int $top
 * @property LanguagesEntity $languages
 */
class MessagesEntity extends Entity
{
    public function getUrl(): string
    {
        return (string) $this->message;
    }
    public function getTitle(): string
    {
        return $this->title;
    }
    public function getDate(): int
    {
        return (int) strtotime($this->fordate);
    }
    public function getCreated(): int
    {
        return (int) strtotime($this->created);
    }
    public function getUpdated(): ?int
    {
        $temp = $this->updated ? strtotime($this->updated) : false;

        return $temp !== false ?
            $temp :
            null;
    }
}
