<?php

declare(strict_types=1);

namespace site\modules\contacts;

use vakata\views\Views;
use RuntimeException;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use vakata\http\Uri;
use vakata\intl\Intl;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class ContactsTemplate
{
    /**
     * @param ContactsService $service
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param Intl $intl
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected ContactsService $service,
        protected Page $page,
        protected Views $views,
        protected Intl $intl,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('contacts', __DIR__ . '/views');
    }
    public function get(Request $req): Response
    {
        $lang = (int)$this->page->language()->lang();
        $towns = $this->service->getTowns($lang);
        /** @var Uri $turl */
        $turl = $req->getAttribute('turl');
        if ((int)$turl->getSegment(0)) {
            $town = $this->service->single($lang, (int)$turl->getSegment(0));
            if (!$town) {
                throw new RuntimeException('Page not found', 404);
            }

            $contacts = $this->service->getContacts($lang, $town->town);
            return new Response(
                200,
                $this->views->render(
                    'contacts::single',
                    [
                        'page'       => $this->page,
                        'widgets'    => $this->widgets,
                        'town'       => $town,
                        'contacts'   => $contacts,
                        'towns'      => $towns,
                        'mapcontent' => $this->params->getString('mapcontent', '') ?? '',
                    ]
                )
            );
        }

        return new Response(
            200,
            $this->views->render(
                'contacts::listing',
                [
                    'page'          => $this->page,
                    'widgets'       => $this->widgets,
                    'contacts'      => $towns,
                    'subtitle'      => $this->params->getString('subtitle', '') ?? '',
                ]
            )
        );
    }
}
