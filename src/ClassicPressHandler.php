<?php

namespace Doubleedesign\ClassicPress\Polyfills;

class ClassicPressHandler {

    public function __construct() {
        add_filter('cp_plugin_compatibility_overrides', [$this, 'assert_plugin_compatibility']);
        add_action('admin_init', [$this, 'enqueue_extra_admin_assets']);
    }

    /**
     * Ensure Simple Page Ordering is treated as compatible with ClassicPress
     * (Requires ClassicPress Plugin Compatibility Override plugin to have any effect)
     *
     * @param  $overrides
     *
     * @return array
     */
    public function assert_plugin_compatibility($overrides): array {
        $overrides[] = 'simple-page-ordering/simple-page-ordering.php';

        return $overrides;
    }

    /**
     * Enqueue extra admin assets to polyfill missing functionality in ClassicPress
     * for selected third-party plugins.
     */
    public function enqueue_extra_admin_assets(): void {
        wp_enqueue_script('jquery-ui-sortable');
        wp_enqueue_script('wp-html-entities',
            plugin_dir_url(dirname(__DIR__)) . 'doublee-classicpress-polyfills/src/assets/html-entities.js',
            [],
            '2.10.1-next.0',
            false
        );
    }
}
