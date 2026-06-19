<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class WS_Cookie_Admin {
    private $options;

    public function __construct() {
        $this->options = get_option( WS_COOKIE_OPTION );
        add_action( 'admin_menu', array( $this, 'add_plugin_page' ) );
        add_action( 'admin_init', array( $this, 'page_init' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
    }

    public function add_plugin_page() {
        add_options_page(
            'WS Cookie Consent',
            'WS Cookie Consent',
            'manage_options',
            'ws-cookie-consent',
            array( $this, 'create_admin_page' )
        );
    }

    public function enqueue_admin_assets( $hook ) {
        if ( $hook !== 'settings_page_ws-cookie-consent' ) return;

        wp_enqueue_style( 'wp-color-picker' );
        wp_enqueue_script(
            'ws-cookie-admin-js',
            WS_COOKIE_PLUGIN_URL . 'admin/js/ws-cookie-admin.js',
            array( 'jquery', 'wp-color-picker' ),
            WS_COOKIE_VERSION,
            true
        );
        wp_enqueue_style(
            'ws-cookie-admin-css',
            WS_COOKIE_PLUGIN_URL . 'admin/css/ws-cookie-admin.css',
            array(),
            WS_COOKIE_VERSION
        );
        wp_localize_script(
            'ws-cookie-admin-js',
            'WS_COOKIE_ADMIN',
            array(
                'restUrl' => rest_url('ws-cookie/v1/options'),
            )
        );

        // ✅ Properly enqueued preview JS instead of inline script
        wp_enqueue_script(
            'ws-cookie-preview',
            WS_COOKIE_PLUGIN_URL . 'admin/js/ws-cookie-preview.js',
            array( 'jquery' ),
            WS_COOKIE_VERSION,
            true
        );
    }

    public function create_admin_page() {
        $this->options = get_option( WS_COOKIE_OPTION );
        ?>
        <div class="wrap">
            <div style="margin-bottom:12px;">
                <a href="https://web-solution.gr" target="_blank">
                    <img src="<?php echo esc_url( WS_COOKIE_PLUGIN_URL . 'assets/logo.png' ); ?>" alt="Web Solution Network" style="max-height:48px;">
                </a>
            </div>
            <h1>WS Cookie Consent by Web Solution Network</h1>
            <form method="post" action="options.php">
            <?php
                settings_fields( 'ws_cookie_option_group' );
                do_settings_sections( 'ws-cookie-consent-admin' );
                submit_button();
            ?>
            </form>
         
            <p>To include the banner manually in a theme template, use <code>do_shortcode('[ws_cookie_banner]');</code></p>
        </div>
        <?php
    }

    public function page_init() {
        register_setting(
            'ws_cookie_option_group',
            WS_COOKIE_OPTION,
            array( $this, 'sanitize' )
        );

        add_settings_section(
            'ws_cookie_setting_section',
            'Main Settings',
            null,
            'ws-cookie-consent-admin'
        );

        add_settings_field(
            'enabled',
            'Enable Banner',
            array( $this, 'enabled_callback' ),
            'ws-cookie-consent-admin',
            'ws_cookie_setting_section'
        );

        add_settings_field(
            'message',
            'Message Text',
            array( $this, 'message_callback' ),
            'ws-cookie-consent-admin',
            'ws_cookie_setting_section'
        );

        add_settings_field(
            'background',
            'Background Color',
            array( $this, 'background_callback' ),
            'ws-cookie-consent-admin',
            'ws_cookie_setting_section'
        );

        add_settings_field(
            'text_color',
            'Text Color',
            array( $this, 'text_color_callback' ),
            'ws-cookie-consent-admin',
            'ws_cookie_setting_section'
        );

        add_settings_field(
            'text_size',
            'Text Size (px)',
            array( $this, 'text_size_callback' ),
            'ws-cookie-consent-admin',
            'ws_cookie_setting_section'
        );

        add_settings_field(
            'position',
            'Position',
            array( $this, 'position_callback' ),
            'ws-cookie-consent-admin',
            'ws_cookie_setting_section'
        );

        add_settings_field(
            'privacy_link',
            'Privacy Policy URL',
            array( $this, 'privacy_link_callback' ),
            'ws-cookie-consent-admin',
            'ws_cookie_setting_section'
        );

        add_settings_field(
            'branding',
            'Show "Powered by" branding (optional)',
            array( $this, 'branding_callback' ),
            'ws-cookie-consent-admin',
            'ws_cookie_setting_section'
        );

        add_settings_field(
            'expire_days',
            'Consent expiration (days)',
            array( $this, 'expire_days_callback' ),
            'ws-cookie-consent-admin',
            'ws_cookie_setting_section'
        );
		
		add_settings_field(
    'accept_text',
    'Accept button text',
    array( $this, 'accept_text_callback' ),
    'ws-cookie-consent-admin',
    'ws_cookie_setting_section'
);

add_settings_field(
    'reject_text',
    'Decline button text',
    array( $this, 'reject_text_callback' ),
    'ws-cookie-consent-admin',
    'ws_cookie_setting_section'
);

add_settings_field(
    'settings_text',
    'Privacy Policy button text',
    array( $this, 'settings_text_callback' ),
    'ws-cookie-consent-admin',
    'ws_cookie_setting_section'
);

    }

 public function sanitize( $input ) {
    $new_input = array();

    // βασικά πεδία
    $new_input['enabled']      = ( isset( $input['enabled'] ) && $input['enabled'] === '1' ) ? '1' : '0';
    $new_input['message']      = isset( $input['message'] ) ? sanitize_text_field( $input['message'] ) : '';
    $new_input['background']   = isset( $input['background'] ) ? sanitize_text_field( $input['background'] ) : '#0b3d91';
    $new_input['text_color']   = isset( $input['text_color'] ) ? sanitize_text_field( $input['text_color'] ) : '#ffffff';
    $new_input['text_size']    = isset( $input['text_size'] ) ? max( 10, min( 36, intval( $input['text_size'] ) ) ) : 16;
    $new_input['position']     = ( isset( $input['position'] ) && in_array( $input['position'], array( 'bottom','top' ), true ) )
                                 ? $input['position'] : 'bottom';
    $new_input['privacy_link'] = isset( $input['privacy_link'] ) ? esc_url_raw( $input['privacy_link'] ) : '';
    $new_input['branding']     = ( isset( $input['branding'] ) && $input['branding'] === '1' ) ? '1' : '0';
    $new_input['expire_days']  = isset( $input['expire_days'] ) ? max( 1, intval( $input['expire_days'] ) ) : 30;

    // ✅ ΝΕΑ πεδία κουμπιών – ΠΡΙΝ το return
    $new_input['accept_text']   = isset( $input['accept_text'] )   ? sanitize_text_field( $input['accept_text'] )   : 'Accept All';
    $new_input['reject_text']   = isset( $input['reject_text'] )   ? sanitize_text_field( $input['reject_text'] )   : 'Reject';
    $new_input['settings_text'] = isset( $input['settings_text'] ) ? sanitize_text_field( $input['settings_text'] ) : 'Privacy Policy';

    return $new_input;
}

public function accept_text_callback() {
    $val = isset($this->options['accept_text']) ? $this->options['accept_text'] : 'Accept All';
    echo '<input type="text" style="width:100%" name="' . esc_attr( WS_COOKIE_OPTION ) . '[accept_text]" value="' . esc_attr( $val ) . '" />';
}

public function reject_text_callback() {
    $val = isset($this->options['reject_text']) ? $this->options['reject_text'] : 'Reject';
    echo '<input type="text" style="width:100%" name="' . esc_attr( WS_COOKIE_OPTION ) . '[reject_text]" value="' . esc_attr( $val ) . '" />';
}

public function settings_text_callback() {
    // αν θες να το λες Privacy Policy στο UI, κράτα το name settings_text για συμβατότητα
    $val = isset($this->options['settings_text']) ? $this->options['settings_text'] : 'Privacy Policy';
    echo '<input type="text" style="width:100%" name="' . esc_attr( WS_COOKIE_OPTION ) . '[settings_text]" value="' . esc_attr( $val ) . '" />';
}

    public function enabled_callback() {
        $val = isset($this->options['enabled']) ? $this->options['enabled'] : '1';
        echo '<label><input type="checkbox" name="' . esc_attr( WS_COOKIE_OPTION ) . '[enabled]" value="1" ' . checked( 1, $val, false ) . '/> Enable banner</label>';
    }

    public function message_callback() {
        $val = isset($this->options['message']) ? $this->options['message'] : '';
        echo '<input type="text" style="width:100%" name="' . esc_attr( WS_COOKIE_OPTION ) . '[message]" value="' . esc_attr( $val ) . '" />';
    }

    public function background_callback() {
        $val = isset($this->options['background']) ? $this->options['background'] : '#111';
        echo '<input type="text" class="ws-color-field" name="' . esc_attr( WS_COOKIE_OPTION ) . '[background]" value="' . esc_attr( $val ) . '" />';
    }

    public function text_color_callback() {
        $val = isset($this->options['text_color']) ? $this->options['text_color'] : '#fff';
        echo '<input type="text" class="ws-color-field" name="' . esc_attr( WS_COOKIE_OPTION ) . '[text_color]" value="' . esc_attr( $val ) . '" />';
    }

    public function text_size_callback() {
        $val = isset($this->options['text_size']) ? intval($this->options['text_size']) : 16;
        echo '<input type="number" min="10" max="36" name="' . esc_attr( WS_COOKIE_OPTION ) . '[text_size]" value="' . esc_attr( $val ) . '" />';
    }

    public function position_callback() {
        $val = isset($this->options['position']) ? $this->options['position'] : 'bottom';
        echo '<select name="' . esc_attr( WS_COOKIE_OPTION ) . '[position]">
            <option value="bottom" ' . selected( 'bottom', $val, false ) . '>Bottom</option>
            <option value="top" ' . selected( 'top', $val, false ) . '>Top</option>
        </select>';
    }

    public function privacy_link_callback() {
        $val = isset($this->options['privacy_link']) ? $this->options['privacy_link'] : '';
        echo '<input type="url" style="width:100%" name="' . esc_attr( WS_COOKIE_OPTION ) . '[privacy_link]" value="' . esc_url( $val ) . '" />';
    }

    public function branding_callback() {
        $val = isset($this->options['branding']) ? $this->options['branding'] : '0';
        echo '<label><input type="checkbox" name="' . esc_attr( WS_COOKIE_OPTION ) . '[branding]" value="1" ' . checked( 1, $val, false ) . '/> Show "Powered by Web Solution Network"</label>';
    }

    public function expire_days_callback() {
        $val = isset($this->options['expire_days']) ? intval($this->options['expire_days']) : 30;
        echo '<input type="number" min="1" name="' . esc_attr( WS_COOKIE_OPTION ) . '[expire_days]" value="' . esc_attr( $val ) . '" />';
    }
}

new WS_Cookie_Admin();