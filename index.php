<?php
/**
 * Plugin Name: Double-E Design ClassicPress Polyfills
 * Description: Polyfills and workarounds for ClassicPress compatibility for selected third-party WordPress plugins.
 * Requires PHP: 8.3
 * Author: Double-E Design
 * Plugin URI: https://github.com/doubleedesign/doublee-classicpress-polyfills
 * Author URI: https://www.doubleedesign.com.au
 * Version: 0.0.1
 * Text domain: doublee-classicpress-polyfills
 */

include __DIR__ . '/vendor/autoload.php';
use Doubleedesign\ClassicPress\Polyfills\PluginEntrypoint;

new PluginEntrypoint();

function activate_doublee_classicpress_polyfills(): void {
    PluginEntrypoint::activate();
}
function deactivate_doublee_classicpress_polyfills(): void {
    PluginEntrypoint::deactivate();
}
function uninstall_doublee_classicpress_polyfills(): void {
    PluginEntrypoint::uninstall();
}
register_activation_hook(__FILE__, 'activate_doublee_classicpress_polyfills');
register_deactivation_hook(__FILE__, 'deactivate_doublee_classicpress_polyfills');
register_uninstall_hook(__FILE__, 'uninstall_doublee_classicpress_polyfills');
