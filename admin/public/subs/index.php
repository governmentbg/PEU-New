<?php

declare(strict_types=1);

require_once __DIR__ . '/../../vendor/autoload.php';

use admin\App;
use vakata\http\Emitter;
use vakata\http\Request;
use vakata\http\Response;
use vakata\jwt\JWT;
use vakata\mail\Mail;

$app = App::init();

(new Emitter())->emit(
    call_user_func(
        function (Request $request) use ($app): Response {
            try {
                $temp = explode(' ', trim($request->getHeaderLine('Authorization')), 2);
                $config = $app->config();

                // try {
                //     $token = JWT::fromString($temp[1] ?? '', $config->getString('MAIL_API_ENCRYPTION_KEY'));
                // } catch (\Throwable $e) {
                //     throw new \Exception('Invalid auth token', 401);
                // }
                // if (
                //     !$token->isSigned() ||
                //     !$token->verify($config->getString('MAIL_API_SIGNATURE_KEY'), 'HS256')
                // ) {
                //     throw new \Exception('Invalid auth token', 401);
                // }
                // if ($token->getClaim('host') !== 'utils') {
                //     throw new \Exception('Invalid host name', 400);
                // }

                if ($request->getMethod() === 'GET') {
                    if (!$request->getQuery('date') || !($date = strtotime($request->getQuery('date')))) {
                        throw new \Exception('Missing param', 400);
                    }

                    $db = $app->db(true);
                    $data = [];

                    $subscribers = [];
                    $pages = [];
                    $mails = [];

                    foreach (
                        $db->all(
                            'SELECT
                                subscribers.subscriber,
                                subscribers.mail,
                                subscriptions.page,
                                subscriptions.lang
                            FROM
                                subscriptions
                            JOIN
                                subscribers ON
                                    subscriptions.subscriber = subscribers.subscriber
                            WHERE
                                subscriptions.unsubscribed IS NULL AND
                                subscriptions.confirmed IS NOT NULL'
                        ) as $item
                    ) {
                        if (!isset($subscribers[$item['subscriber']])) {
                            $subscribers[$item['subscriber']] = [
                                'mail'  => $item['mail'],
                                'pages' => []
                            ];
                        }
                        $subscribers[$item['subscriber']]['pages'][] = $item['page'] . '-' . $item['lang'];

                        $pages[$item['page'] . '-' . $item['lang']] = [
                            'page' => $item['page'],
                            'lang' => $item['lang']
                        ];
                    }

                    foreach ($pages as $item) {
                        foreach (
                            $db->all(
                                'SELECT
                                    title,
                                    url,
                                    content,
                                    template
                                FROM
                                    tree_data_pub
                                WHERE
                                    hidden = 0 AND
                                    template IN (4, 10) AND
                                    id = ? AND
                                    lang = ?',
                                $item
                            ) as $page
                        ) {
                            $data[$item['page'] . '-' . $item['lang']] = [
                                'title'     => $page['title'],
                                'template'  => $page['template'],
                                'items'     => []
                            ];

                            if ((int) $page['template'] === 4) {
                                $tags = json_decode($page['content'], true)[4]['tags'] ?? [];
                                $temp = $db->table('news');

                                if (count($tags)) {
                                    $temp->filter('tags.tag', $tags);
                                }
                            } else {
                                $temp = $db->table('messages');
                            }
                            $temp->where(
                                'hidden = 0 AND visible_beg <= ? AND (visible_end IS NULL OR visible_end >= ?)',
                                [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s') ]
                            )
                                ->filter('lang', $item['lang'])
                                ->filter('fordate', date('Y-m-d', $date));

                            $data[$item['page'] . '-' . $item['lang']]['items'] = $temp->select([ 'title' ]);
                        }
                    }
                    $views = $app->views();
                    $views->addFolder(
                        'subscriptions',
                        realpath($this->config->getString('BASEDIR') . '/app/views/subscriptions')
                    );

                    foreach ($subscribers as $subscriber) {
                        $mails[] = base64_encode((string) (new Mail(
                                $config->getString('MAIL_FROM'),
                                'Subject',
                                $views->render(
                                    'subscriptions::publications',
                                    [
                                        'pages'     => $data,
                                        'userPages' => $subscriber['pages']
                                    ]
                                )
                            ))
                            ->setTo($subscriber['mail']));
                    }

                    return (new Response())
                        ->setContentTypeByExtension('json')
                        ->setBody(json_encode($data));
                }

                throw new \Exception('Not found', 404);
            } catch (\Throwable $e) {
                $code = (int) ($e->getCode() >= 400 && $e->getCode() < 600 ? $e->getCode() : 500);

                return (new Response($code))
                    ->setContentTypeByExtension('json')
                    ->setBody(json_encode([ 'error' => $code === 500 ? 'Internal Server Error' : $e->getMessage() ]));
            }
        },
        $app->req()
    )
);
