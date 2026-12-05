<?php

namespace Wayu\Theme\classes;

class WayuClassLoad
{

    private static array $classes = [];

    public function __construct()
    {
        if (wy_is_user_center_theme()) {
            self::$classes[] = WayuUserCenter::class;
        }
        add_action('init', array($this, '__wp_init'));
    }

    public function __wp_init()
    {
        $this->load_class();
    }

    public static function add_class(IWayuClassLoad $class)
    {
        self::$classes[] = $class;
    }

    private static function load_class()
    {
        foreach (self::$classes as $class) {
            $class::load();
        }
    }
}

interface IWayuClassLoad
{
    public static function load();
}
