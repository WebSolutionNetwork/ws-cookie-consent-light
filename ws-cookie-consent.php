<?php
/**
 * Plugin Name: WS Cookie Consent Light
 * Plugin URI:  https://web-solution.gr/ws-cookie-consent-light
 * Description: Lightweight and customizable GDPR cookie consent banner with admin panel and optional branding by Web Solution Network.
 * Version: 1.0.2
 * Author: Web Solution Network
 * Author URI: https://web-solution.gr
 * License: GPLv2 or later
 * Text Domain: ws-cookie-consent-light-by-web-solution-network
 * Domain Path: /languages
 * Tested up to: 6.8
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants
define( 'WS_COOKIE_VERSION', '1.0.2' );
define( 'WS_COOKIE_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WS_COOKIE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WS_COOKIE_OPTION', 'ws_cookie_options' );

// Autoload / includes
require_once WS_COOKIE_PLUGIN_DIR . 'includes/class-ws-cookie-loader.php';
require_once WS_COOKIE_PLUGIN_DIR . 'admin/class-ws-cookie-admin.php';

// Initialize plugin
function ws_cookie_init() {
    $loader = new WS_Cookie_Loader();
    $loader->run();
}
add_action( 'plugins_loaded', 'ws_cookie_init' );

// Activation hook - set defaults
function ws_cookie_activate() {
    $defaults = array(
        'enabled'       => '1',
        'position'      => 'bottom',
        'background'    => '#0b3d91', // Web Solution blue
        'text_color'    => '#ffffff',
        'message'       => 'This website uses cookies to enhance your browsing experience. Read our Privacy Policy for more information.',
        'accept_text'   => 'Accept all',
        'reject_text'   => 'Reject',
        'settings_text' => 'Settings',
        'privacy_link'  => '',
        'branding'      => '0', // ✅ default OFF for opt-in requirement
        'expire_days'   => 30,
    );
    if ( ! get_option( WS_COOKIE_OPTION ) ) {
        add_option( WS_COOKIE_OPTION, $defaults );
    }
}
register_activation_hook( __FILE__, 'ws_cookie_activate' );

// Uninstall handled by uninstall.php
