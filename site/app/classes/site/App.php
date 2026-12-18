<?php

declare(strict_types=1);

namespace site;

use webpublic\App as BaseApp;
use RuntimeException;
use site\components\Site;
use site\exceptions\ValidationException;
use site\helpers\APIMailSender;
use site\helpers\Captcha;
use site\helpers\Router;
use site\modules\subscriptions\SubscriptionsService;
use site\modules\banners\BannersImagesWidget;
use site\modules\banners\BannersWidget;
use vakata\config\Config;
use vakata\http\Response;
use site\modules\galleries\GalleryTemplate;
use site\modules\news\NewsTemplate;
use site\modules\news\NewsWidget;
use site\modules\pages\AccordionWidgets;
use site\modules\pages\FaqWidgets;
use site\modules\pages\TaxesInsuranceWidgets;
use site\modules\pages\AccordionSidebarWidgets;
use site\modules\pages\BlocksWidgets;
use site\modules\pages\CombinedWidget;
use site\modules\pages\DocumentsWidget;
use site\modules\pages\HomepageTemplate;
use site\modules\pages\LinksIconsWidget;
use site\modules\pages\LinksWidget;
use site\modules\pages\SliderWidget;
use site\modules\pages\PageTemplate;
use site\modules\pages\SearchTemplate;
use site\modules\pages\LocalSearchTemplate;
use site\modules\pages\RichtextWidget;
use site\modules\pages\SitemapTemplate;
use site\modules\pages\TextWidget;
use site\modules\polls\PollsTemplate;
use site\modules\services\ServicesTemplate;
use site\modules\pages\PageNavigationTemplate;
use site\modules\videos\VideosTemplate;
use vakata\http\Request;
use vakata\jwt\JWT;
use vakata\views\Views;
use site\Jobs;
use site\modules\contacts\ContactsTemplate as SettlementsContactsTemplate;
use site\modules\contacts\ContactsWidget;
use site\modules\documents\DocumentsTemplate;
use site\modules\dok\DokTemplate;
use site\modules\dok\DokWidget;
use site\modules\galleries\GalleriesWidget;
use site\modules\jobs\JobsTemplate;
use site\modules\messages\MessagesTemplate;
use site\modules\news\NewsLinksWidget;
use site\modules\nraservices\NraservicesTemplate;
use site\modules\pages\CategoryServicesTemplate;
use site\modules\pages\ContactsTemplate;
use site\modules\pages\TaxesTemplate;
use site\modules\pages\TaxesWidgets;
use site\modules\pages\TaxesListWidgets;
use site\modules\videos\VideoWidget;
use vakata\http\Uri;
use vakata\mail\driver\SenderInterface;

class App extends BaseApp
{
    public static function init(): self
    {
        $schema = $_SERVER['APP_TENANT'] ?? null;

        if (!isset($schema)) {
            throw new RuntimeException('Invalid schema');
        }

        /** @psalm-suppress InvalidArgument */
        return new self(
            (require __DIR__ . '/../../../env/' . $schema . '.php') ??
                Config::parseEnvFile(__DIR__ . '/../../../env/' . $schema)
        );
    }

    public function defaults(): array
    {
        return array_merge(
            parent::defaults(),
            [
                "WEATHER_API_URL"               => "",
                "WEATHER_API_TOKEN"             => "",
                "SUBSCRIPTIONS_URL"             => "subscriptions",
                "SUBSCRIPTIONS_CONFIRM_URL"     => "subscriptions/confirm",
                "SUBSCRIPTIONS_SUBSCRIBE_URL"   => "subscriptions/subscribe",
                "MAIL_FROM"                     => "",
                "MAIL_API_URL"                  => "",
                "MAIL_API_SIGNATURE_KEY"        => "signature",
                "MAIL_API_ENCRYPTION_KEY"       => "encryption",
                "CALENDAR_URL"                  => "calendar",
                "CONTACTS_URL"                  => "contacts",
            ]
        );
    }
    /**
     * @param string $name
     * @return class-string
     */
    protected function templateMapper(string $name): string
    {
        $map = [
            'news'              => NewsTemplate::class,
            'page'              => PageTemplate::class,
            'searchpage'        => SearchTemplate::class,
            'homepage'          => HomepageTemplate::class,
            'contacts'          => ContactsTemplate::class,
            'messages'          => MessagesTemplate::class,
            'sitemap'           => SitemapTemplate::class,
            'gallery'           => GalleryTemplate::class,
            'services'          => ServicesTemplate::class,
            'polls'             => PollsTemplate::class,
            'videos'            => VideosTemplate::class,
            'settlements'       => SettlementsContactsTemplate::class,
            'nraservices'       => NraservicesTemplate::class,
            'dok'               => DokTemplate::class,
            'jobs'              => JobsTemplate::class,
            'page_navigation'   => PageNavigationTemplate::class,
            'documents'         => DocumentsTemplate::class,
            'category_services' => CategoryServicesTemplate::class,
            'taxes'             => TaxesTemplate::class,
            'local_search'      => LocalSearchTemplate::class,
        ];

        return $map[$name] ?? throw new RuntimeException('Unknown template ' . $name);
    }
    /**
     * @param string $name
     * @return class-string<\webpublic\modules\WidgetInterface>
     */
    protected function widgetMapper(string $name): string
    {
        $map = [
            'news'              => NewsWidget::class,
            'richtext'          => RichtextWidget::class,
            'text'              => TextWidget::class,
            'links-icons'       => LinksIconsWidget::class,
            'links'             => LinksWidget::class,
            'banners'           => BannersWidget::class,
            'banners-images'    => BannersImagesWidget::class,
            'documents'         => DocumentsWidget::class,
            'accordion'         => AccordionWidgets::class,
            'slider'            => SliderWidget::class,
            'combined'          => CombinedWidget::class,
            'news_links'        => NewsLinksWidget::class,
            'galleries'         => GalleriesWidget::class,
            'settlements'       => ContactsWidget::class,
            'dok'               => DokWidget::class,
            'faq'               => FaqWidgets::class,
            'blocks'            => BlocksWidgets::class,
            'taxes_insurance'   => TaxesInsuranceWidgets::class,
            'accordion_sidebar' => AccordionSidebarWidgets::class,
            'taxes'             => TaxesWidgets::class,
            'taxes_list'        => TaxesListWidgets::class,
            'video'             => VideoWidget::class,
        ];
        return $map[$name] ?? throw new RuntimeException('Unknown widget ' . $name);
    }
    public function site(array $data): Site
    {
        return new Site(
            $data,
            $this->cache()->getSet(
                'config',
                function (): array {
                    return $this->di()->instance(Jobs::class)->getConfig();
                }
            )
        );
    }
    public function core(Request $req): Response
    {
        $this->mail();
        /** @var array<string,mixed> $sites */
        static $sites = [];
        /** @var array<string,int> $domains */
        static $domains = [];
        try {
            $preview = $req->getQuery('preview') !== null;
            $token = null;
            $previews = [];
            if ($preview) {
                try {
                    $token = JWT::fromString($req->getQuery('preview'), $this->config->getString('ENCRYPTIONKEY'));
                    if (
                        !$token->isValid() ||
                        !$token->isSigned() ||
                        !$token->verify($this->config->getString('SIGNATUREKEY'))
                    ) {
                        throw new RuntimeException();
                    }
                } catch (\Exception $e) {
                    throw new RuntimeException('Invalid preview token', 403);
                }
                $previews = $this->cache()->get('sites.preview');
                if (!$previews) {
                    throw new RuntimeException('No preview available', 403);
                }
            }
            if (!count($sites)) {
                $sites = $this->cache()->getSet(
                    'sites' . ($preview ? '.preview' : ''),
                    function (): array {
                        return $this->di()->instance(Jobs::class)->sites();
                    }
                );
                $domains = $sites['domains'];
                unset($sites['domains']);
            }
            // matching the domain is done on the main array - no need to use previews
            $match = null;
            $host = $req->getUrl()->getHost() ?: 'default';
            $path = trim($req->getUrl()->getPath(), '/');
            foreach ($domains as $domain => $site) {
                $temp = explode('/', $domain, 2);
                $sdomain = $temp[0];
                $sprefix = $temp[1] ?? null;
                if ($sdomain !== $host) {
                    continue;
                }
                if (
                    (!isset($sprefix) || strpos($path, $sprefix) === 0) &&
                    (!isset($match) || strlen($match) < strlen($domain))
                ) {
                    $match = $site;
                }
            }
            if (!$match) {
                $match = array_keys($sites)[0];
            }
            if (!isset($domain) || !in_array($domain, $sites[$match]['domains'])) {
                $domain = $sites[$match]['domains'][0];
            }
            $sites[$match]['domain'] = $domain;
            $site = $this->site($sites[$match]);

            if ($preview && $token) {
                if (!isset($previews[$match])) {
                    throw new RuntimeException("Invalid preview", 403);
                }
                $previews[$match]['domain'] = $domain;
                $site = $this->site($previews[$match]);
            }

            if (strpos($host, '/')) {
                $temp = explode('/', $match, 2);
                $this->url()->setBasePath($temp[1] ?? null);
            }
            if ($req->getUrl()->getSegment(0) === $this->config()->getString('SUBSCRIPTIONS_URL')) {
                return $this->subscriptions($req, $site);
            }
            $url = mb_strtolower(trim($this->url()->getRealPath(true), '/'));
            if ($redirect = $site->getRedirect($url)) {
                $redirect = preg_match('(^(http|/))', $redirect) ?
                    $redirect :
                    $this->url()->get($redirect);
                return (new Response(303, null, ['Location' => $redirect ]));
            }
            $page = $site->getPageFromUrl($url);
            if (!$page) {
                throw new RuntimeException('Page not found', 404);
            }
            if (
                $token &&
                ($token->getClaim('id') !== $page->id() || $token->getClaim('lang') !== $page->language()->lang())
            ) {
                throw new RuntimeException('Invalid token', 403);
            }
            $turl = clone $req->getUrl();
            $tempUrl = implode(
                '/',
                array_map(
                    'rawurlencode',
                    array_filter(
                        explode(
                            '/',
                            $page->url()
                        )
                    )
                )
            );
            $turl->setBasePath(rtrim($turl->getBasePath(true), '/') . '/' . ltrim($tempUrl, '/'));
            $this->views()->addData([
                'turl' => $turl
            ]);
            $req = $req->withAttribute('turl', $turl);
            $this->di()->register($site);
            $this->di()->register($page);

            // make sure there is a schema
            $this->db(true);
            // register mappers
            $this->mappers();

            // setup translations
            $this->intl()->setLanguage($page->language()->code());

            $content = $preview && $token ?
                (string)$this->db()->val(
                    "SELECT content FROM tree_data WHERE id = ? AND lang = ? AND version = ?",
                    [ $page->id(), $page->language()->lang(), $token->getClaim('version') ]
                ) :
                (string)$this->db()->val(
                    "SELECT content FROM tree_data_pub WHERE id = ? AND lang = ?",
                    [ $page->id(), $page->language()->lang() ]
                );
            $content = json_decode($content, true) ?? [];
            $page->template()->addWidgets($content['widgets'] ?? []);
            $page->template()->addParams($content[(string)$page->template()->id()] ?? []);
            $res = $this->di()->invoke($this->template($page), strtolower($req->getMethod()));
            if ($preview || (int)$page->getSetting('nocache')) {
                $res->withAddedHeader('X-No-Cache', '1');
            }

            return $res;
        } catch (\Throwable $e) {
            $code = (int)($e->getCode() >= 400 && $e->getCode() < 600 ? $e->getCode() : 500);
            if ($code >= 500) {
                $this->logger()->critical($e->getMessage());
            }
            return $this->error($code, $site ?? null);
        }
    }
    public function views(): Views
    {
        $views = parent::views();

        $views->addData([
            'formatByteSize' => function (int $bytes): string {
                if ($bytes == 0) {
                    return '0 kB';
                }
                if ($bytes >= 1073741824) {
                    $bytes = number_format($bytes / 1073741824, 2) . ' GB';
                } elseif ($bytes >= 1048576) {
                    $bytes = number_format($bytes / 1048576, 2) . ' MB';
                } elseif ($bytes >= 1024) {
                    $bytes = number_format($bytes / 1024, 2) . ' kB';
                } elseif ($bytes > 1) {
                    $bytes = $bytes . ' B';
                } else {
                    $bytes = '0 B';
                }
                return $bytes;
            },
            'cli'       => $this->config->getBool('CLI'),
            'isExternalLink' => function (?string $data) {
                if (!isset($data)) {
                    return false;
                }

                $uri = new Uri($data);

                return (bool) $uri->getScheme();
            },
            'subscribePath' => $this->config->getString('SUBSCRIPTIONS_SUBSCRIBE_URL')
        ]);

        return $views;
    }
    public function middleware(string $class): callable
    {
        switch ($class) {
            case \base\middleware\CSP::class: // if CSP
                return new \base\middleware\CSP(
                    $this->views(),
                    [
                        'default-src'    => "'self'",
                        'script-src'     => ["'self'", "'nonce-{__NONCE__}'", "https://www.youtube.com"],
                        'style-src'      => ["'self'", "'nonce-{__NONCE__}'", "https://www.youtube.com"],
                        'img-src'        => [
                            "'self'",
                            "data:",
                            "blob:",
                            "https://*.openstreetmap.org",
                            "https://img.youtube.com"
                        ],
                        'font-src'       => ["'self'", "data:"],
                        'frame-src'      => [
                            "'self'",
                            "https://www.youtube.com",
                            "https://www.youtube-nocookie.com",
                            "https://youtube-nocookie.com"
                        ],
                        'style-src-elem' => ["'self'", "'nonce-{__NONCE__}'", "https://www.youtube.com"],
                        'style-src-attr' => [
                            "'self'",
                            "'nonce-{__NONCE__}'",
                            "'unsafe-inline'",
                            "https://www.youtube.com"
                        ]
                    ],
                    'csp-report'
                );
            default:
                return parent::middleware($class);
        }
    }
    public function middlewares(): array
    {
        return [
            "MIDDLEWARE_HEALTH" => \webpublic\middleware\Health::class,
            "MIDDLEWARE_GZIP" => \base\middleware\Gzip::class,
            "MIDDLEWARE_CACHE" => \base\middleware\Cache::class,
            "MIDDLEWARE_MINIFY" => \base\middleware\Minify::class,
            "MIDDLEWARE_LOGGER" => \base\middleware\Logger::class,
            "MIDDLEWARE_CLIENTIP" => \base\middleware\ClientIP::class,
            "MIDDLEWARE_FIXER" => \base\middleware\Fixer::class,
            "MIDDLEWARE_SESSION" => \base\middleware\Session::class,
            "MIDDLEWARE_HTTPS" => \base\middleware\HTTPS::class,
            // "MIDDLEWARE_OWASP" => \base\middleware\OWASP::class,
            "MIDDLEWARE_CSP" => \base\middleware\CSP::class,
            // "MIDDLEWARE_FP" => \base\middleware\FP::class,
            // "MIDDLEWARE_PP" => \base\middleware\PP::class,
            "MIDDLEWARE_IDS" => \base\middleware\IDS::class,
            "MIDDLEWARE_CORS" => \base\middleware\CORS::class,
            "MIDDLEWARE_INTL" => \base\middleware\Intl::class,
            "MIDDLEWARE_UPLOADS" => \base\middleware\Uploads::class,
            "MIDDLEWARE_TRANSACTION" => \base\middleware\Transaction::class
        ];
    }
    public function error(int $code, ?Site $site = null): Response
    {
        return new Response(
            $code,
            $this->views()
                ->render(
                    'site::' . ($code >= 400 && $code < 500 ? '404' : '500'),
                    [
                        'page'  => isset($site) ?
                            $site->getHomepage(1) :
                            null
                    ]
                )
        );
    }
    protected function subscriptions(Request $request, Site $site): Response
    {
        $router = new Router();
        $config = $this->config();
        $subscriptions = $this->di()->instance(SubscriptionsService::class);
        $this->db(true);
        $this->mappers();

        $router
            ->get(
                '/' . ltrim($config->getString('SUBSCRIPTIONS_URL')),
                function (Request $request) use ($subscriptions, $config, $site): Response {
                    $data = $request->getQuery('token', '', 'string');

                    try {
                        $token = $subscriptions->validateSubscriptionsToken($data);
                        $pages = $subscriptions->getSubscriptions((int) $token->getClaim('subscriber'), $site);
                    } catch (\Throwable $e) {
                        $error = true;
                    }

                    $code = Captcha::generateCode();

                    return new Response(
                        200,
                        $this->views()
                            ->render(
                                'site::subscriptions',
                                [
                                    'page'          => $site->getHomepage(1),
                                    'pages'         => isset($error) ? null : $pages ?? [],
                                    'captcha'       => Captcha::draw($code),
                                    'hash'          => $subscriptions->hash($code),
                                    'errors'        => $error ?? $request->getQuery('error', null),
                                    'success'       => $request->getQuery('success', null),
                                    'token'         => $data,
                                    'subscribePath' => $config->getString('SUBSCRIPTIONS_URL')
                                ]
                            )
                    );
                }
            )
            ->post(
                '/' . ltrim($config->getString('SUBSCRIPTIONS_URL')),
                function (Request $request) use ($subscriptions, $config): Response {
                    /** @var Uri $url */
                    $url = $request->getUrl();
                    $intl = $this->intl();
                    $params = $request->getPost();

                    $errors = [];
                    $log = null;

                    try {
                        $token = $subscriptions->validateSubscriptionsToken($params['token'] ?? '');
                        $subscriptions->saveSubscriptions((int) $token->getClaim('subscriber'), $params);
                    } catch (ValidationException $e) {
                        $errors = array_filter(
                            array_merge(
                                $e->getErrors(),
                                [ $e->getMessage() ]
                            )
                        );
                    } catch (\Throwable $e) {
                        $errors = [ 'errors.common' ];
                        $log = 'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine();
                    } finally {
                        $response = new Response();

                        if (count($errors)) {
                            $response->withStatus($log ? 500 : 400);

                            if ($log) {
                                $response->withHeader('X-Log', $log);
                            }
                            if ($request->isAjax()) {
                                $code = Captcha::generateCode();
                                $response->setBody(
                                    json_encode([
                                        'errors' => array_map(
                                            function (string $error) use ($intl): string {
                                                return $intl->get($error);
                                            },
                                            $errors
                                        ),
                                        'captcha' => [
                                            'hash'  => $subscriptions->hash($code),
                                            'image' => Captcha::draw($code)
                                        ]
                                    ]) ?: ''
                                )->setContentTypeByExtension('json');
                            } else {
                                $response->withHeader(
                                    'Location',
                                    $url->get($config->getString('SUBSCRIPTIONS_URL'), [ 'error' => 1 ])
                                );
                            }
                        } else {
                            if ($request->isAjax()) {
                                $code = Captcha::generateCode();
                                $response->setBody(
                                    json_encode([
                                        'success' => true,
                                        'captcha' => [
                                            'hash'  => $subscriptions->hash($code),
                                            'image' => Captcha::draw($code)
                                        ]
                                    ]) ?: ''
                                )->setContentTypeByExtension('json');
                            } else {
                                $response->withHeader(
                                    'Location',
                                    $url->get($config->getString('SUBSCRIPTIONS_URL'), [ 'success' => 1 ])
                                );
                            }
                        }

                        return $response;
                    }
                }
            )
            ->get(
                '/' . ltrim($config->getString('SUBSCRIPTIONS_CONFIRM_URL')),
                function (Request $request) use ($subscriptions, $config, $site): Response {
                    $data = $request->getQuery('token', '', 'string');
                    if (!$request->getQuery('success', false, 'bool')) {
                        try {
                            $token = $subscriptions->validateConfirmationToken($data);
                            $subscriptions->validateSubscription($token);
                        } catch (\Throwable $e) {
                            $error = true;
                        }
                    }

                    return new Response(
                        200,
                        $this->views()
                            ->render(
                                'site::subscriptions-confirm',
                                [
                                    'page'      => $site->getHomepage(1),
                                    'path'      => $config->getString('SUBSCRIPTIONS_CONFIRM_URL'),
                                    'error'     => $error ?? false,
                                    'success'   => (bool) $request->getQuery('success', false),
                                    'token'     => $data
                                ]
                            )
                    );
                }
            )
            ->post(
                '/' . ltrim($config->getString('SUBSCRIPTIONS_CONFIRM_URL')),
                function (Request $request) use ($subscriptions, $config): Response {
                    $url = $request->getUrl();
                    try {
                        $data = $request->getPost('token', '', 'string');
                        $token = $subscriptions->validateConfirmationToken($data);
                        $subscriptions->validateSubscription($token);
                        $subscriptions->confirm($token);
                    } catch (\Throwable $e) {
                        return (new Response())
                            ->withHeader(
                                'Location',
                                $url->get(
                                    $config->getString('SUBSCRIPTIONS_CONFIRM_URL'),
                                    [
                                        'error' => 1,
                                        'token' => $data ?? ""
                                    ]
                                )
                            );
                    }

                    return (new Response())
                        ->withHeader(
                            'Location',
                            $url->get(
                                $config->getString('SUBSCRIPTIONS_CONFIRM_URL'),
                                [
                                    'success'   => 1,
                                    'token'     => $data
                                ]
                            )
                        );
                }
            )
            ->post(
                '/' . ltrim($config->getString('SUBSCRIPTIONS_SUBSCRIBE_URL')),
                function (Request $request) use ($subscriptions, $site): Response {
                    /** @var Uri $url */
                    $url = $request->getUrl();
                    $intl = $this->intl();
                    $params = $request->getPost();

                    $errors = [];
                    $log = null;

                    try {
                        $page = $site->getPage(
                            (int) ($params['page'] ?? 0),
                            (int) ($params['lang'] ?? 0)
                        );

                        if (!$page) {
                            throw new ValidationException('subscription.errors.invalidpage');
                        }

                        $subscriptions->subscribe($params, $page);
                    } catch (ValidationException $e) {
                        $errors = array_filter(
                            array_merge(
                                $e->getErrors(),
                                [ $e->getMessage() ]
                            )
                        );
                    } catch (\Throwable $e) {
                        $errors = [ 'errors.common' ];
                        $log = 'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine();
                    } finally {
                        $response = new Response();

                        if (count($errors)) {
                            $response->withStatus($log ? 500 : 400);

                            if ($log) {
                                $response->withHeader('X-Log', $log);
                            }
                            if ($request->isAjax()) {
                                $code = Captcha::generateCode();
                                $response->setBody(
                                    json_encode([
                                        'errors' => array_map(
                                            function (string $error) use ($intl): string {
                                                return $intl->get($error);
                                            },
                                            $errors
                                        ),
                                        'captcha' => [
                                            'hash'  => $subscriptions->hash($code),
                                            'image' => Captcha::draw($code)
                                        ]
                                    ]) ?: ''
                                )->setContentTypeByExtension('json');
                            } else {
                                $response->withHeader('Location', $url->get(''));
                            }
                        } else {
                            if ($request->isAjax()) {
                                $code = Captcha::generateCode();
                                $response->setBody(
                                    json_encode([
                                        'success' => true,
                                        'captcha' => [
                                            'hash'  => $subscriptions->hash($code),
                                            'image' => Captcha::draw($code)
                                        ]
                                    ]) ?: ''
                                )->setContentTypeByExtension('json');
                            } else {
                                $response->withHeader('Location', $url->get(''));
                            }
                        }

                        return $response;
                    }
                }
            );

        return $router->run($request);
    }
    public function mail(): SenderInterface
    {
        if ($this->container->has(SenderInterface::class)) {
            return $this->container->get(SenderInterface::class);
        }
        $config = $this->config();

        if (
            $config->getString('MAIL_API_URL') &&
            $config->getString('MAIL_API_ENCRYPTION_KEY') &&
            $config->getString('MAIL_API_SIGNATURE_KEY')
        ) {
            $mail = new APIMailSender(
                $this->config()->getString('MAIL_API_URL'),
                $this->req()->getUrl()->getHost(),
                $config->getString('MAIL_API_SIGNATURE_KEY'),
                $config->getString('MAIL_API_ENCRYPTION_KEY')
            );

            $this->container->register($mail);
            $this->container->alias(get_class($mail), ['mail']);
        } else {
            $mail = parent::mail();
        }

        return $mail;
    }
}
