<?php declare(strict_types=1);

namespace Juslintek\Projects;

defined('ABSPATH') || exit;

/**
 * Admin settings for Juslintek Projects.
 */
final class Settings {

    private const GROUP = 'juslintek_projects_settings_group';
    private const PAGE  = 'juslintek-projects-settings';

    private const OPT_PRIORITY = 'juslintek_projects_default_priority';

    /** Register the settings submenu under the Projects menu. */
    public static function register_menu(): void {
        add_submenu_page(
            'edit.php?post_type=' . ProjectSystem::CPT_PROJECT,
            __('Project Settings', 'juslintek-projects'),
            __('Settings', 'juslintek-projects'),
            'manage_options',
            self::PAGE,
            [__CLASS__, 'render_page']
        );
    }

    /** Register options with typed sanitisers. */
    public static function register_settings(): void {
        register_setting(self::GROUP, self::OPT_PRIORITY, [
            'type'              => 'string',
            'sanitize_callback' => [__CLASS__, 'sanitize_priority'],
            'default'           => 'normal',
        ]);
    }

    /** Whitelist the default priority. */
    public static function sanitize_priority(mixed $value): string {
        return ProjectSystem::sanitizePriority($value);
    }

    /** Configured default task priority. */
    public static function defaultPriority(): string {
        $value = (string) get_option(self::OPT_PRIORITY, 'normal');
        return in_array($value, ProjectSystem::PRIORITIES, true) ? $value : 'normal';
    }

    /** Render the settings screen. */
    public static function render_page(): void {
        if (! current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to access this page.', 'juslintek-projects'));
        }

        echo '<div class="wrap">';
        echo '<h1>' . esc_html__('Project Settings', 'juslintek-projects') . '</h1>';
        echo '<form method="post" action="options.php">';
        settings_fields(self::GROUP);
        echo '<table class="form-table" role="presentation"><tbody>';

        echo '<tr><th scope="row"><label for="juslintek_projects_default_priority">' . esc_html__('Default task priority', 'juslintek-projects') . '</label></th><td>';
        echo '<select id="juslintek_projects_default_priority" name="' . esc_attr(self::OPT_PRIORITY) . '">';
        $current = self::defaultPriority();
        foreach (ProjectSystem::PRIORITIES as $slug) {
            echo '<option value="' . esc_attr($slug) . '"' . selected($current, $slug, false) . '>' . esc_html(ucfirst($slug)) . '</option>';
        }
        echo '</select></td></tr>';

        echo '</tbody></table>';
        submit_button(__('Save settings', 'juslintek-projects'));
        echo '</form>';

        echo '<h2>' . esc_html__('Kanban board', 'juslintek-projects') . '</h2>';
        echo '<p>' . esc_html__('Embed a board with the shortcode:', 'juslintek-projects') . ' <code>[juslintek_board project="ID"]</code></p>';
        echo '</div>';
    }
}
