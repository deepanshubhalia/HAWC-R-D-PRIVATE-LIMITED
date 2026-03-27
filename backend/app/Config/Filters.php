<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;

class Filters extends BaseConfig
{
    public $filters = [
        'csrf'       => ['before' => ['admin/*']],
        'toolbar'    => ['after' => []],
        'honeypot'   => ['before' => []],
        'invalidauth' => ['before' => []],
        'noauth'     => ['before' => []],
    ];

    public $filterInfo = [
        'csrf'       => ['filter' => CSRF::class, 'direction' => 'before', 'arguments' => []],
        'toolbar'    => ['filter' => DebugToolbar::class, 'direction' => 'after'],
        'honeypot'   => ['filter' => Honeypot::class, 'direction' => 'before'],
        'invalidauth' => ['filter' => \App\Filters\InvalidAuth::class, 'direction' => 'before'],
        'noauth'     => ['filter' => \App\Filters\NoAuth::class, 'direction' => 'before'],
    ];
}
