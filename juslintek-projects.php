<?php
/**
 * Plugin Name: Juslintek Projects
 * Plugin URI: https://github.com/juslintek/juslintek-projects
 * Description: Project management with Kanban boards and tasks.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 8.1
 * Author: Linas Jusys
 * Author URI: https://github.com/juslintek
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: juslintek-projects
 */

defined('ABSPATH') || exit;

define('JUSLINTEK_PROJECTS_VERSION', '1.0.0');
define('JUSLINTEK_PROJECTS_FILE', __FILE__);
define('JUSLINTEK_PROJECTS_DIR', plugin_dir_path(__FILE__));
define('JUSLINTEK_PROJECTS_URL', plugin_dir_url(__FILE__));

require_once __DIR__ . '/autoload.php';

add_action('init', [\Juslintek\Projects\ProjectSystem::class, 'register']);
add_action('init', [\Juslintek\Projects\Board::class, 'register_shortcode']);

// Task editing meta box.
add_action('add_meta_boxes', [\Juslintek\Projects\MetaBox::class, 'register']);
add_action('save_post_' . \Juslintek\Projects\ProjectSystem::CPT_TASK, [\Juslintek\Projects\MetaBox::class, 'save']);

// Admin settings page.
add_action('admin_menu', [\Juslintek\Projects\Settings::class, 'register_menu']);
add_action('admin_init', [\Juslintek\Projects\Settings::class, 'register_settings']);

add_action('plugins_loaded', function () {
    if (defined('WP_CLI') && WP_CLI) {
        \WP_CLI::add_command('juslintek-project', \Juslintek\Projects\CLI\ProjectCommand::class);
    }
});
