<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use RuntimeException;
use vakata\database\DBInterface;
use webadmin\modules\site\pages\PagesModule as BasePagesModule;
use webadmin\modules\site\pages\SearchpageTemplate;
use webadmin\modules\site\TemplateInterface;
use webadmin\modules\site\WidgetInterface;

class PagesModule extends BasePagesModule
{
    public function getTemplates(): array
    {
        return [ 
            'homepage', 
            'page', 
            'searchpage', 
            'contacts', 
            'sitemap',
            'page_navigation',
            'category_services',
            'taxes',
            'local_search',
        ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        $db = $this->container->instance(DBInterface::class);

        switch ($name) {
            case 'homepage':
                return new HomepageTemplate();
            case 'page':
                return $this->container->instance(PageTemplate::class, ['db' => $db]);
            case 'contacts':
                return new ContactsTemplate();
            case 'sitemap':
                return new SitemapTemplate();
            case 'searchpage':
                return new SearchpageTemplate();    
            case 'category_services':
                return new CategoryServicesTemplate();
            case 'taxes':
                return new TaxesTemplate();
            case 'local_search':
                return new LocalSearchTemplate();
            case 'page_navigation':
                return $this->container->instance(PageNavigationTemplate::class, ['db' => $db]);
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
                'combined',
                'faq',
                'blocks',
                'taxes_insurance',
                'accordion_sidebar',
                'taxes',
                'taxes_list',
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
            case 'faq':
                return new FaqWidget(); 
            case 'blocks':
                return new BlocksWidget(); 
            case 'taxes_insurance':
                return new TaxesInsuranceWidget();
            case 'accordion_sidebar':
                return new AccordionSidebarWidget(); 
            case 'taxes':
                return new TaxesWidget();
            case 'taxes_list':
                return new TaxesListWidget();
            default:
                return parent::getWidget($name);
        }
    }
}
