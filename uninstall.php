<?php
/**
 * Uninstall routine for Hey Azora Companion.
 *
 * @package HeyAzoraCompanion
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'hey_azora_companion_options' );
