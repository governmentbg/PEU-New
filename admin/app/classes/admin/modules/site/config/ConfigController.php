<?php

declare(strict_types=1);

namespace admin\modules\site\config;

use vakata\http\Request as Request;
use vakata\http\Response as Response;
use vakata\http\Uri as Url;
use webadmin\components\html\Form as Form;
use webadmin\components\html\Field as Field;
use vakata\views\Views;
use vakata\intl\Intl;

class ConfigController
{
    protected ConfigService $service;

    public function __construct(ConfigService $service)
    {
        $this->service = $service;
    }
    public function getIndex(Response $res, Views $views, Intl $intl): Response
    {
        $views->addFolder('config', __DIR__ . '/views');

        $form = new Form();
        $layout = [];

        $langs = $this->service->getLangs();
        $enabled = $this->service->getEnabledLangs();
        $fields = $this->service->getFields();

        foreach ($langs as $lang) {
            $layout[] = 'tab:' . $lang['local'];
            $layout[] = [ 't:b:cfg.columns.lang:4','lang[' . $lang['lang'] . ']:12' ];
            $form->addField(
                (new Field(
                    'checkbox',
                    [ 'name'    => 'lang[' . $lang['lang'] . ']' ],
                    [ 'label'   => '']
                ))
                ->setValue(isset($enabled[$lang['lang']]) ? 1 : 0)
            );
            foreach ($fields as $group => $items) {
                $layout[] = 'cfg.groups.' . $group;
                foreach ($items as $field => $type) {
                    $form->addField(
                        new Field(
                            $type,
                            [ 'name'    => $group . '[' . $field . '][' . $lang['lang'] . ']' ],
                            [ 'label'   => '' ]
                        )
                    );
                    $layout[] = [
                        't:b:cfg.columns.' . $field . ':4',
                        $group . '[' . $field . '][' . $lang['lang'] . ']:12'
                    ];
                }
            }
        }

        $form->setLayout($layout)
            ->populate($this->service->getConfig());

        return $res->setBody(
            $views->render(
                'config::index',
                [
                    'form' => $form
                ]
            )
        );
    }
    public function postIndex(Request $req, Response $res, Url $url): Response
    {
        $this->service->setConfig($req->getPost());

        return $res->withStatus(303)->withHeader('Location', $url->linkTo($url->getSegment(0)));
    }
}
