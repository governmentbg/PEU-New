<?php

declare(strict_types=1);

namespace site\helpers;

use RuntimeException;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;
use Throwable;
use vakata\http\Request;
use vakata\http\Response;

class Router
{
    protected RouteCollection $routes;
    protected ?string $group;
    protected array $groups;

    public function __construct()
    {
        $this->routes = new RouteCollection();

        $this->group = null;
        $this->groups = [];
    }
    public function add(
        array|string $methods,
        array|string $url,
        callable $callback,
        array $requirements = [],
        ?string $name = null
    ): static {
        if (!is_array($url)) {
            $url = [ $url ];
        }

        foreach ($url as $item) {
            $this->routes->add(
                $name ?? md5($this->group . $item . implode('_', (is_array($methods) ? $methods : [ $methods ]))),
                (new Route(
                    ($this->group ?? '') . $item,
                    [ 'callback' => $callback, 'pre' => $this->groups[$this->group] ?? [] ],
                    $requirements
                )
                )
                ->setMethods($methods)
            );
        }

        return $this;
    }
    public function group(string $group, ?array $pre = []): static
    {
        $this->group = $group;

        if (isset($pre)) {
            $this->groups[$this->group] = $pre;
        }

        return $this;
    }
    public function get(
        array|string $url,
        callable $callback,
        array $requirements = [],
        ?string $name = null
    ): static {
        return $this->add('get', $url, $callback, $requirements, $name);
    }
    public function post(
        array|string $url,
        callable $callback,
        array $requirements = [],
        ?string $name = null
    ): static {
        return $this->add('post', $url, $callback, $requirements, $name);
    }
    public function delete(
        array|string $url,
        callable $callback,
        array $requirements = [],
        ?string $name = null
    ): static {
        return $this->add('delete', $url, $callback, $requirements, $name);
    }
    public function put(
        array|string $url,
        callable $callback,
        array $requirements = [],
        ?string $name = null
    ): static {
        return $this->add('put', $url, $callback, $requirements, $name);
    }
    public function head(
        array|string $url,
        callable $callback,
        array $requirements = [],
        ?string $name = null
    ): static {
        return $this->add('head', $url, $callback, $requirements, $name);
    }
    public function options(
        array|string $url,
        callable $callback,
        array $requirements = [],
        ?string $name = null
    ): static {
        return $this->add('options', $url, $callback, $requirements, $name);
    }
    public function patch(
        array|string $url,
        callable $callback,
        array $requirements = [],
        ?string $name = null
    ): static {
        return $this->add('patch', $url, $callback, $requirements, $name);
    }
    public function run(Request $request): Response
    {
        $url = $request->getUrl();

        $context = new RequestContext(
            $url->getBasePath(true),
            $request->getMethod(),
            $url->getHost(),
            $url->getScheme(),
            $url->getPort() ?? 80,
            $url->getPort() ?? 443,
            $url->getPath(),
            $url->getQuery()
        );

        $matcher = new UrlMatcher($this->routes, $context);

        try {
            /** @var array{callback:callable,_route:string} */
            $found = $matcher->match($url->getRealPath(true));
        } catch (Throwable $e) {
            throw new RuntimeException('Page not found', 404);
        }

        $params = [
            $request,
            array_filter(
                $found,
                function (mixed $value, string $key): bool {
                    return !in_array($key, [ 'callback', '_route', 'pre' ]);
                },
                ARRAY_FILTER_USE_BOTH
            )
        ];

        if (count($found['pre'])) {
            foreach ($found['pre'] as $key => $item) {
                if (isset($found[$key])) {
                    $params = array_merge($params, call_user_func_array($item, $params));
                }
            }
        }

        return call_user_func_array($found['callback'], $params);
    }
}
