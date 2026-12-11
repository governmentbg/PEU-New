<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $directorate
 * @property string $title
 * @property ?string $functions
 * @property ?string $director
 * @property ?string $employees
 * @property int $hidden
 * @property string $created
 * @property ?string $updated
 * @property ?string $items
 */
class DirectoratesEntity extends Entity
{
    public function getUrl(): string
    {
        return (string) $this->directorate;
    }
    public function getTitle(): string
    {
        return $this->title;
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
    public function getFunctionsText(): ?string
    {
        return $this->functions;
    }
    public function getDirectorText(): ?string
    {
        return $this->director;
    }
    public function getEmployeesText(): ?string
    {
        return $this->employees;
    }
    /** @return array<int,array{title:string,code:string,address:string,phone:string,mail:string,fax:?string,circulation:string,transit:string,special:string,export:string,hours:array,coordinates:string}> */
    public function getItems(): array
    {
        return $this->items ?
            array_map(
                function (array $item): array {
                    $item['hours'] = array_filter(explode("\n", str_replace("\r\n", "\n", $item['hours'])));

                    return $item;
                },
                json_decode($this->items, true)
            ) :
            [];
    }
}
