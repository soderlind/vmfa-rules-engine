<?php
/**
 * Plugin Name: Virtual Media Folders - Rules Engine
 * Plugin URI: https://github.com/soderlind/vmfa-rules-engine
 * Description: Rule-based automatic folder assignment for media uploads. Add-on for Virtual Media Folders.
 * Version: 1.8.2
 * Author: Per Soderlind
 * Author URI: https://soderlind.no
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: vmfa-rules-engine
 * Domain Path: /languages
 * Requires at least: 7.0
 * Requires PHP: 8.3
 * Requires Plugins: virtual-media-folders
 *
 * @package VmfaRulesEngine
 */

defined( 'ABSPATH' ) || exit;

// Plugin constants.
define( 'VMFA_RULES_ENGINE_VERSION', '1.8.2' );
define( 'VMFA_RULES_ENGINE_FILE', __FILE__ );
define( 'VMFA_RULES_ENGINE_PATH', plugin_dir_path( __FILE__ ) );
define( 'VMFA_RULES_ENGINE_URL', plugin_dir_url( __FILE__ ) );
define( 'VMFA_RULES_ENGINE_BASENAME', plugin_basename( __FILE__ ) );

// Composer autoload.
if ( file_exists( VMFA_RULES_ENGINE_PATH . 'vendor/autoload.php' ) ) {
	require_once VMFA_RULES_ENGINE_PATH . 'vendor/autoload.php';
}

// Update checker via GitHub releases.
if ( ! class_exists( \Soderlind\WordPress\GitHubUpdater::class ) ) {
	require_once __DIR__ . '/class-github-updater.php';
}
\Soderlind\WordPress\GitHubUpdater::init(
	github_url: 'https://github.com/soderlind/vmfa-rules-engine',
	plugin_file: VMFA_RULES_ENGINE_FILE,
	plugin_slug: 'vmfa-rules-engine',
	name_regex: '/vmfa-rules-engine\.zip/',
	branch: 'main',
);

/**
 * Initialize the plugin.
 *
 * @return void
 */
function vmfa_rules_engine_init() {
	// The parent plugin (Virtual Media Folders 2.0.0+) provides the add-on base class.
	// Bail with an admin notice if it is missing so we never fatal.
	if ( ! class_exists( \VirtualMediaFolders\Addon\AbstractPlugin::class ) ) {
		add_action( 'admin_notices', 'vmfa_rules_engine_parent_notice' );
		return;
	}

	VmfaRulesEngine\Plugin::get_instance()->init();
}
add_action( 'plugins_loaded', 'vmfa_rules_engine_init', 20 );

/**
 * Admin notice shown when the required parent plugin is missing or outdated.
 *
 * @return void
 */
function vmfa_rules_engine_parent_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-error"><p>%s</p></div>',
		esc_html__(
			'Virtual Media Folders - Rules Engine requires the "Virtual Media Folders" plugin (version 2.0.0 or later) to be installed and active.',
			'vmfa-rules-engine'
		)
	);
}

/**
 * Activation hook.
 *
 * @return void
 */
function vmfa_rules_engine_activate() {
	// Set default options if not exists.
	if ( false === get_option( 'vmfa_rules_engine_rules' ) ) {
		update_option( 'vmfa_rules_engine_rules', array() );
	}
}
register_activation_hook( __FILE__, 'vmfa_rules_engine_activate' );

/**
 * Deactivation hook.
 *
 * @return void
 */
function vmfa_rules_engine_deactivate() {
	// Clean up transients if any.
	delete_transient( 'vmfa_rules_engine_preview_cache' );
}
register_deactivation_hook( __FILE__, 'vmfa_rules_engine_deactivate' );
