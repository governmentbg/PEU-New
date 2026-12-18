<?php

declare(strict_types=1);

namespace site\modules\dok;

use vakata\views\Views;
use RuntimeException;
use vakata\config\Config;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use vakata\http\Uri;
use vakata\intl\Intl;
use webpublic\components\Pagination;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class DokTemplate
{
    /**
     * @param DokService $service
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param Intl $intl
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected DokService $service,
        protected Page $page,
        protected Views $views,
        protected Intl $intl,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('dok', __DIR__ . '/views');
    }
    public function get(Request $req): Response
    {
        $lang = (int)$this->page->language()->lang();
        $json = stripos($req->getUrl()->getPath(), '/json') !== false;

        // dd($json);

        /** @var Uri $turl */
        $turl = $req->getAttribute('turl');
        if ((int)$turl->getSegment(0)) {
            
            $calendar = $this->service->single($lang, (int)$turl->getSegment(0));
            if (!$calendar) {
                if($json) {
                    return new Response()
                        ->setBody(json_encode([
                            "message" => "Page not found"
                        ]))
                        ->setContentTypeByExtension('json');
                }
                throw new RuntimeException('Page not found', 404);
            }

            if($json) {
                return new Response()
                    ->setBody(json_encode([
                        "data" => $calendar
                    ]))
                    ->setContentTypeByExtension('json');
            }

            return new Response(
                200,
                $this->views->render(
                    'dok::single',
                    [
                        'page'       => $this->page,
                        'widgets'    => $this->widgets,
                        'calendar'   => $calendar,
                        'mapcontent' => $this->params->getString('mapcontent', '') ?? '',
                    ]
                )
            );
        }

        $params = [
            'regulations' => $req->getQuery('regulations'),
            'year'        => $req->getQuery('year', date('Y')),
            'month'       => $req->getQuery('month', date('m'))
        ];

        $pagination = new Pagination(
            max(1, $req->getQuery('p', 1, 'int')),
            $this->params->getInt('count', 9) ?: 9,
            $params,
            $req->getUrl()->getRealPath(true)
        );

        [ 'count' => $count, 'items' => $items ] = $this->service->listing(
            $lang,
            $params,
            $pagination->getCurrentPage(),
            $pagination->getPerPage(),
            $json
        );
        $pagination->setItemsCount($count);

        $regulations = $this->service->getRegulations($lang);
        $firstYear = $this->service->firstYear($lang);

        if($json) {
            return new Response()
                ->setBody(json_encode([
                    "paginate"  => $pagination->json($req->getUri()),
                    "data"      => $items
                ]))
                ->setContentTypeByExtension('json');
        }

        return new Response(
            200,
            $this->views->render(
                'dok::listing',
                [
                    'page'          => $this->page,
                    'widgets'       => $this->widgets,
                    'regulations'   => $regulations,
                    'firstYear'     => $firstYear,
                    'currentYear'   => $params['year'] ?? date('Y'),
                    'currentMonth'  => $params['month'] ?? date('m'),
                    'selectedRegulations'  => $params['regulations'] ?? [],
                    'doks'          => $items,
                    'pagination'    => $pagination,
                    'subtitle'      => $this->params->getString('subtitle', '') ?? '',
                ]
            )
        );
    }
}
