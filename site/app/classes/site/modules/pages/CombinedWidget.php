<?php

declare(strict_types=1);

namespace site\modules\pages;

use site\modules\polls\PollsService;
use vakata\cache\CacheInterface;
use vakata\config\Config;
use vakata\views\Views;
use webpublic\components\Page;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class CombinedWidget implements WidgetInterface
{
    /**
     * @param Views $views
     * @param PollsService $polls
     * @param Page $page
     * @param CacheInterface $cache
     * @param Config $config
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected Views $views,
        protected PollsService $polls,
        protected Page $page,
        protected CacheInterface $cache,
        protected Config $config,
        protected array $params = []
    ) {
        $views->addFolder('pages', __DIR__ . '/views');
    }
    public function render(): string
    {
        $params = new ParamsContainer($this->params);

        $weather = null;
        if ($params->getNonEmptyString('lat') && $params->getNonEmptyString('lng')) {
            $key = 'weather';
            $weather = $this->cache->get($key, null);

            if (!isset($weather)) {
                try {
                    $response = file_get_contents(
                        $this->config->getString('WEATHER_API_URL') . '?' .
                            http_build_query([
                                'lat'   => $params->getNonEmptyString('lat'),
                                'lon'   => $params->getNonEmptyString('lng'),
                                'appid' => $this->config->getString('WEATHER_API_TOKEN'),
                                'lang'  => 'bg',
                                'units' => 'metric'
                            ])
                    );

                    $response = json_decode($response ?: "{}", true);

                    if (
                        is_array($response) &&
                        isset($response['main']['temp']) &&
                        isset($response['weather'][0]['icon'])
                    ) {
                        $weather = [
                            'temp'      => round($response['main']['temp']),
                            'icon'      => $response['weather'][0]['icon'],
                            'created'   => time()
                        ];
                    }
                } catch (\Throwable $e) {
                    $weather = null;
                }
            }
            if ($weather) {
                $this->cache->set($key, $weather, 60 * 60);
            }
        }

        return $this->views->render(
            'pages::combinedwidget',
            [
                'weather'   => $weather,
                'signals'   => $params->getNonEmptyString('signals'),
                'polls'     => $params->getNonEmptyString('polls'),
                'poll'      => $params->getInt('poll') ?
                    $this->polls->single($this->page->language()->lang(), $params->getInt('poll')) :
                    null
            ]
        );
    }
}
