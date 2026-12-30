<?php
/**
 * Removes the plugin's saved settings when it is deleted.
 */
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
delete_option( 'ahead_assistant_settings' );
