<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}
// Delete saved options
delete_option( 'ws_cookie_options' );
