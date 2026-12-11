<?php

declare(strict_types=1);

namespace site\components;

use vakata\phptree\Node;
use webpublic\components\Language;
use webpublic\components\Menu;
use webpublic\components\Page as BasePage;
use webpublic\components\TemplateConfig;

class Page extends BasePage
{
    protected array $params;
    public function __construct(
        Site $site,
        Language $language,
        Node $node,
        Menu $menu,
        TemplateConfig $template,
        array $params = []
    ) {
        parent::__construct($site, $language, $node, $menu, $template);

        $this->params = $params;

        if (isset($this->params['meta'])) {
            foreach ($this->params['meta'] as $key => $value) {
                if (!isset($this->meta[$key]) && isset($value[$this->language->lang()])) {
                    $this->setMeta($key, $value[$this->language->lang()]);
                }
            }
        }
        if (!isset($this->meta['og:title']) && $this->getParam('title', 'meta')) {
            $this->setMeta('og:title', $this->getParam('title', 'meta'));
        }
        if (!isset($this->meta['og:image']) && $this->getParam('logo', 'base')) {
            $this->setMeta('og:image', $this->getParam('logo', 'base'));
        }
        if (!isset($this->meta['twitter:title']) && $this->getParam('title', 'meta')) {
            $this->setMeta('twitter:title', $this->getParam('title', 'meta'));
        }
        if (!isset($this->meta['twitter:image']) && $this->getParam('logo', 'base')) {
            $this->setMeta('twitter:image', $this->getParam('logo', 'base'));
        }
        if (!isset($this->meta['og:description']) && $this->getParam('description', 'meta')) {
            $this->setMeta('og:description', $this->getParam('description', 'meta'));
        }
        if (!isset($this->meta['twitter:description']) && $this->getParam('description', 'meta')) {
            $this->setMeta('twitter:description', $this->getParam('description', 'meta'));
        }
    }
    public function created(): ?int
    {
        return $this->node->created ? (int) strtotime($this->node->created) : null;
    }
    public function getLogo(): ?int
    {
        $logo = $this->getParam('logo');

        return isset($logo) ? (int) $logo : null;
    }
    public function getLogoRight(): ?int
    {
        $logo = $this->getParam('logo_right');

        return isset($logo) ? (int) $logo : null;
    }
    public function getParam(string $key, ?string $group = 'base'): mixed
    {
        return $this->params[$group][$key][$this->language->lang()] ?? null;
    }
}
