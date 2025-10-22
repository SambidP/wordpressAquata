<?php

/**
 * Bootstraps the theme
 *
 * @package AQUATA
 */

namespace AQUATA_THEME\Inc;

use AQUATA_THEME\Inc\Traits\Singleton;

class AQUATA_THEME
{
    use Singleton;

    protected function __construct()
    {
        // load class

        Assets::get_instance();
        $this->setup_hooks();
    }

    protected function setup_hooks()
    {
        // actions and filters
    }

}
