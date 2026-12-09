<?php

declare(strict_types=1);

namespace site\components;

use webpublic\components\Menu;
use site\components\Page;
use webpublic\components\Site as BaseSite;

class Site extends BaseSite
{
    protected array $params;
    public function __construct(array $data, array $params = [])
    {
        parent::__construct($data);

        $this->params = $params;
    }
    public function getPage(int $id, int $lang): ?Page
    {
        if (!isset($this->trees[$lang])) {
            return null;
        }
        $node = $this->trees[$lang]->getNode($id);
        if (!isset($node) || !$node->template || !isset($this->templates[$node->template])) {
            return null;
        }

        return new Page(
            $this,
            $this->languages[$lang],
            $node,
            $this->menus[$node->menu] ?? $this->menus['_' . (string)$lang] ?? new Menu([]),
            $this->templates[$node->template],
            $this->params
        );
    }
}
