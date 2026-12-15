<?php
/**
 * Cleanup plugin options when Mobile Bottom Bar is uninstalled.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'mbb_settings' );
