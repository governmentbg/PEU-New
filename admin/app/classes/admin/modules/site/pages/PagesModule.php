<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use RuntimeException;
use webadmin\modules\site\pages\PagesModule as BasePagesModule;
use webadmin\modules\site\pages\SearchpageTemplate;
use webadmin\modules\site\TemplateInterface;
use webadmin\modules\site\WidgetInterface;

class PagesModule extends BasePagesModule
{
    public function getTemplates(): array
    {
        return [ 'homepage', 'page', 'searchpage', 'contacts', 'sitemap' ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        switch ($name) {
            case 'homepage':
                return new HomepageTemplate();
            case 'page':
                return new PageTemplate();
            case 'contacts':
                return new ContactsTemplate();
            case 'sitemap':
                return new SitemapTemplate();
            case 'searchpage':
                return new SearchpageTemplate();
            default:
                throw new RuntimeException();
        }
    }
    public function getWidgets(): array
    {
        return array_merge(
            parent::getWidgets(),
            [
                'accordion',
                'documents',
                'links',
                'links-icons',
                'slider',
                'combined'
            ]
        );
    }
    public function getWidget(string $name): WidgetInterface
    {
        switch ($name) {
            case 'accordion':
                return new AccordionWidget();
            case 'documents':
                return new DocumentsWidget();
            case 'links':
                return new LinksWidget();
            case 'links-icons':
                return new LinksIconsWidget();
            case 'slider':
                return new SliderWidget();
            case 'combined':
                return new CombinedWidget();
            default:
                return parent::getWidget($name);
        }
    }
}
