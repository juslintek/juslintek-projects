<?php declare(strict_types=1);

namespace Juslintek\Projects;

defined('ABSPATH') || exit;

/**
 * Project + task CPTs, task-status taxonomy and default seed terms.
 */
final class ProjectSystem {

    public const CPT_PROJECT = 'jltek_project';
    public const CPT_TASK    = 'jltek_task';
    public const TAX_STATUS  = 'juslintek_task_status';

    public const META_PROJECT_ID = '_juslintek_projects_project_id';
    public const META_ASSIGNEE   = '_juslintek_projects_assignee';
    public const META_DUE_DATE   = '_juslintek_projects_due_date';
    public const META_PRIORITY   = '_juslintek_projects_priority';

    public const PRIORITIES = ['low', 'normal', 'high', 'urgent'];

    /** Default board columns: slug => label. */
    public const STATUSES = [
        'todo'        => 'To Do',
        'in-progress' => 'In Progress',
        'review'      => 'Review',
        'done'        => 'Done',
    ];

    /** Register CPTs, taxonomy and meta; seed default statuses once. */
    public static function register(): void {
        register_post_type(self::CPT_PROJECT, [
            'labels'       => ['name' => __('Projects', 'juslintek-projects'), 'singular_name' => __('Project', 'juslintek-projects')],
            'public'       => false,
            'show_ui'      => true,
            'show_in_rest' => false,
            'menu_icon'    => 'dashicons-clipboard',
            'supports'     => ['title', 'editor', 'custom-fields'],
        ]);
        register_post_type(self::CPT_TASK, [
            'labels'       => ['name' => __('Tasks', 'juslintek-projects'), 'singular_name' => __('Task', 'juslintek-projects')],
            'public'       => false,
            'show_ui'      => true,
            'show_in_rest' => false,
            'show_in_menu' => 'edit.php?post_type=' . self::CPT_PROJECT,
            'supports'     => ['title', 'editor', 'custom-fields'],
        ]);

        register_taxonomy(self::TAX_STATUS, self::CPT_TASK, [
            'labels'            => ['name' => __('Status', 'juslintek-projects')],
            'hierarchical'      => false,
            'show_ui'           => true,
            'show_in_rest'      => false,
            'show_admin_column' => true,
        ]);

        $auth_callback = static function ($allowed = false, $meta_key = '', $object_id = 0): bool {
            unset($allowed, $meta_key);
            $post_id = is_numeric($object_id) ? (int) $object_id : 0;
            return $post_id > 0 ? current_user_can('edit_post', $post_id) : current_user_can('edit_posts');
        };

        register_post_meta(self::CPT_TASK, self::META_PROJECT_ID, [
            'type'              => 'integer',
            'single'            => true,
            'show_in_rest'      => false,
            'sanitize_callback' => 'absint',
            'auth_callback'     => $auth_callback,
        ]);
        register_post_meta(self::CPT_TASK, self::META_ASSIGNEE, [
            'type'              => 'integer',
            'single'            => true,
            'show_in_rest'      => false,
            'sanitize_callback' => 'absint',
            'auth_callback'     => $auth_callback,
        ]);
        register_post_meta(self::CPT_TASK, self::META_DUE_DATE, [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => false,
            'sanitize_callback' => 'sanitize_text_field',
            'auth_callback'     => $auth_callback,
        ]);
        register_post_meta(self::CPT_TASK, self::META_PRIORITY, [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => false,
            'sanitize_callback' => [__CLASS__, 'sanitizePriority'],
            'auth_callback'     => $auth_callback,
        ]);

        self::seedStatuses();
    }

    /** Whitelist a task priority against allowed values. */
    public static function sanitizePriority(mixed $value): string {
        $value = sanitize_key(is_scalar($value) ? (string) $value : '');
        return in_array($value, self::PRIORITIES, true) ? $value : 'normal';
    }

    /** Insert the default status terms once (flag-guarded). */
    private static function seedStatuses(): void {
        if (get_option('juslintek_projects_seeded')) {
            return;
        }
        foreach (self::STATUSES as $slug => $label) {
            if (! term_exists($slug, self::TAX_STATUS)) {
                wp_insert_term($label, self::TAX_STATUS, ['slug' => $slug]);
            }
        }
        update_option('juslintek_projects_seeded', 1, false);
    }
}
