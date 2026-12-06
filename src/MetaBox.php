<?php declare(strict_types=1);

namespace Juslintek\Projects;

defined('ABSPATH') || exit;

/**
 * Task editing meta box (project, assignee, priority, due date).
 */
final class MetaBox {

    private const NONCE = 'juslintek_projects_meta';

    /** Register the meta box on the task CPT. */
    public static function register(): void {
        add_meta_box(
            'juslintek_projects_task_details',
            __('Task Details', 'juslintek-projects'),
            [__CLASS__, 'render'],
            ProjectSystem::CPT_TASK,
            'side',
            'default'
        );
    }

    /** Render the meta box fields. */
    public static function render(\WP_Post $post): void {
        wp_nonce_field(self::NONCE, self::NONCE);

        $project  = (int) get_post_meta($post->ID, ProjectSystem::META_PROJECT_ID, true);
        $assignee = (int) get_post_meta($post->ID, ProjectSystem::META_ASSIGNEE, true);
        $priority = (string) get_post_meta($post->ID, ProjectSystem::META_PRIORITY, true);
        $priority = $priority !== '' ? $priority : 'normal';
        $due      = (string) get_post_meta($post->ID, ProjectSystem::META_DUE_DATE, true);

        echo '<p><label for="juslintek_projects_project"><strong>' . esc_html__('Project', 'juslintek-projects') . '</strong></label><br>';
        echo '<select id="juslintek_projects_project" name="juslintek_projects_project" style="width:100%">';
        echo '<option value="0">' . esc_html__('— None —', 'juslintek-projects') . '</option>';
        // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_numberposts -- bounded project picker.
        foreach (get_posts(['post_type' => ProjectSystem::CPT_PROJECT, 'numberposts' => 200]) as $proj) {
            echo '<option value="' . esc_attr((string) $proj->ID) . '"' . selected($project, $proj->ID, false) . '>' . esc_html($proj->post_title) . '</option>';
        }
        echo '</select></p>';

        echo '<p><label for="juslintek_projects_assignee"><strong>' . esc_html__('Assignee', 'juslintek-projects') . '</strong></label><br>';
        echo '<select id="juslintek_projects_assignee" name="juslintek_projects_assignee" style="width:100%">';
        echo '<option value="0">' . esc_html__('— Unassigned —', 'juslintek-projects') . '</option>';
        foreach (get_users(['fields' => ['ID', 'display_name'], 'number' => 200]) as $user) {
            echo '<option value="' . esc_attr((string) $user->ID) . '"' . selected($assignee, $user->ID, false) . '>' . esc_html($user->display_name) . '</option>';
        }
        echo '</select></p>';

        echo '<p><label for="juslintek_projects_priority"><strong>' . esc_html__('Priority', 'juslintek-projects') . '</strong></label><br>';
        echo '<select id="juslintek_projects_priority" name="juslintek_projects_priority">';
        foreach (ProjectSystem::PRIORITIES as $slug) {
            echo '<option value="' . esc_attr($slug) . '"' . selected($priority, $slug, false) . '>' . esc_html(ucfirst($slug)) . '</option>';
        }
        echo '</select></p>';

        echo '<p><label for="juslintek_projects_due"><strong>' . esc_html__('Due date', 'juslintek-projects') . '</strong></label><br>';
        echo '<input type="date" id="juslintek_projects_due" name="juslintek_projects_due" value="' . esc_attr($due) . '"></p>';
    }

    /** Persist the meta box fields. */
    public static function save(mixed $post_id = 0): void {
        $post_id = is_numeric($post_id) ? (int) $post_id : 0;
        if ($post_id <= 0) {
            return;
        }
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        if (! isset($_POST[self::NONCE]) || ! wp_verify_nonce(sanitize_key(wp_unslash($_POST[self::NONCE])), self::NONCE)) {
            return;
        }
        if (! current_user_can('edit_post', $post_id)) {
            return;
        }

        // Nonce + capability verified above.
        update_post_meta($post_id, ProjectSystem::META_PROJECT_ID, isset($_POST['juslintek_projects_project']) ? absint(wp_unslash($_POST['juslintek_projects_project'])) : 0);
        update_post_meta($post_id, ProjectSystem::META_ASSIGNEE, isset($_POST['juslintek_projects_assignee']) ? absint(wp_unslash($_POST['juslintek_projects_assignee'])) : 0);
        update_post_meta($post_id, ProjectSystem::META_DUE_DATE, sanitize_text_field(wp_unslash($_POST['juslintek_projects_due'] ?? '')));
        $priority = sanitize_key(wp_unslash($_POST['juslintek_projects_priority'] ?? 'normal'));
        update_post_meta($post_id, ProjectSystem::META_PRIORITY, ProjectSystem::sanitizePriority($priority));
    }
}
