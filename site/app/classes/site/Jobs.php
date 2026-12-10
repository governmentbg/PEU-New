<?php

declare(strict_types=1);

namespace site;

use webpublic\Jobs as BaseJobs;

class Jobs extends BaseJobs
{
    public function __construct(App $app)
    {
        parent::__construct($app);
        $this->app = $app;
        $this->cnf = $app->config();
    }
    public function getConfig(): array
    {
        $db = $this->app->db();
        $data = [];

        foreach ($db->all('SELECT * FROM cfg') as $item) {
            $data[$item['grp']][$item['key']][$item['lang']] = $item['value'];
        }

        return $data;
    }
}
