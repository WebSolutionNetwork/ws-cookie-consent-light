<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class WS_Cookie_Loader {
    public function __construct() {
        // hooks for public
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_public_assets' ) );
        add_action( 'wp_footer', array( $this, 'print_banner' ), 20 );
        add_shortcode( 'ws_cookie_banner', array( $this, 'shortcode_banner' ) );
        // allow REST to read settings (for preview in admin via ajax)
        add_action( 'rest_api_init', array( $this, 'register_rest_routes' ) );
    }

    public function run() {
        // Nothing else for now
    }

    public function enqueue_public_assets() {
        wp_register_style( 'ws-cookie-css', WS_COOKIE_PLUGIN_URL . 'public/css/ws-cookie.css', array(), WS_COOKIE_VERSION );
        wp_register_script( 'ws-cookie-js', WS_COOKIE_PLUGIN_URL . 'public/js/ws-cookie.js', array( 'jquery' ), WS_COOKIE_VERSION, true );
        wp_localize_script( 'ws-cookie-js', 'WS_COOKIE_DATA', $this->get_localized_data() );
        wp_enqueue_style( 'ws-cookie-css' );
        wp_enqueue_script( 'ws-cookie-js' );
    }

    private function get_localized_data() {
        $opts = get_option( WS_COOKIE_OPTION );
        if ( ! $opts ) $opts = array();
        return array(
            'enabled' => isset($opts['enabled']) ? $opts['enabled'] : '1',
            'position' => isset($opts['position']) ? $opts['position'] : 'bottom',
            'background' => isset($opts['background']) ? $opts['background'] : '#111',
            'text_color' => isset($opts['text_color']) ? $opts['text_color'] : '#fff',
            'text_size' => isset($opts['text_size']) ? intval($opts['text_size']) : 16,
            'message' => isset($opts['message']) ? $opts['message'] : 'This website uses cookies.',
            'accept_text' => isset($opts['accept_text']) ? $opts['accept_text'] : 'Accept all',
            'reject_text' => isset($opts['reject_text']) ? $opts['reject_text'] : 'Reject',
            'settings_text' => isset($opts['settings_text']) ? $opts['settings_text'] : 'Settings',
            'privacy_link' => isset($opts['privacy_link']) ? $opts['privacy_link'] : '',
            'branding' => isset($opts['branding']) ? $opts['branding'] : '1',
            'expire_days' => isset($opts['expire_days']) ? intval($opts['expire_days']) : 30,
        );
    }

    public function print_banner() {
        $opts = get_option( WS_COOKIE_OPTION );
        if ( ! $opts || isset($opts['enabled']) && $opts['enabled'] !== '1' ) {
            return;
        }
        // Minimal fallback HTML - JS will style it
        ?>
        <div id="ws-cookie-consent" class="ws-cookie-consent" aria-live="polite" role="dialog" style="display:none;">
            <div class="ws-cookie-inner">
                <div class="ws-cookie-message" id="ws-cookie-message"></div>
                <div class="ws-cookie-actions">
                    <button id="ws-cookie-reject" class="ws-cookie-btn ws-cookie-reject" type="button"></button>
                    <button id="ws-cookie-settings" class="ws-cookie-btn ws-cookie-settings" type="button"></button>
                    <button id="ws-cookie-accept" class="ws-cookie-btn ws-cookie-accept" type="button"></button>
                </div>
            </div>
        </div>
        <?php
    }

    public function shortcode_banner() {
        ob_start();
        $this->print_banner();
        return ob_get_clean();
    }

    public function register_rest_routes() {
        register_rest_route( 'ws-cookie/v1', '/options', array(
            'methods' => 'GET',
            'callback' => array( $this, 'rest_get_options' ),
            'permission_callback' => function() { return current_user_can('manage_options'); }
        ) );
    }

    public function rest_get_options() {
        return get_option( WS_COOKIE_OPTION );
    }
}
