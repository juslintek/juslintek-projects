<?php
/**
 * Uninstall Juslintek Projects.
 *
 * Removes all plugin options, projects/tasks, task-status terms, and post meta cleanly on SQLite and MySQL.
 */

defined('ABSPATH') || exit;
defined('WP_UNINSTALL_PLUGIN') || exit;

global $wpdb;

// Remove plugin options (current and legacy prefixes).
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$wpdb->query(
    $wpdb->prepare(
        "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s ESCAPE '!' OR option_name LIKE %s ESCAPE '!'",
        'juslintek!_projects!_%',
        'gratis!_project!_%'
    )
);

// Remove custom post type data and associated post meta via WordPress API.
do {
    $juslintek_projects_post_ids = get_posts([
        'post_type'      => ['jltek_project', 'jltek_task', 'gratis_project', 'gratis_task'],
        'post_status'    => ['publish', 'pending', 'draft', 'auto-draft', 'future', 'private', 'inherit', 'trash'],
        'posts_per_page' => 100,
        'fields'         => 'ids',
        'no_found_rows'  => true,
    ]);
    $juslintek_projects_batch_count = count($juslintek_projects_post_ids);
    foreach ($juslintek_projects_post_ids as $juslintek_projects_post_id) {
        wp_delete_post((int) $juslintek_projects_post_id, true);
    }
} while (100 === $juslintek_projects_batch_count);

// Remove task status taxonomy terms (current and legacy slugs).
foreach (['juslintek_task_status', 'task_status'] as $juslintek_projects_tax) {
    if (! taxonomy_exists($juslintek_projects_tax)) {
        register_taxonomy($juslintek_projects_tax, ['jltek_task', 'gratis_task'], ['public' => false]);
    }
    $juslintek_projects_term_ids = get_terms([
        'taxonomy'   => $juslintek_projects_tax,
        'hide_empty' => false,
        'fields'     => 'ids',
    ]);
    if (! is_wp_error($juslintek_projects_term_ids) && is_array($juslintek_projects_term_ids)) {
        foreach ($juslintek_projects_term_ids as $juslintek_projects_term_id) {
            wp_delete_term((int) $juslintek_projects_term_id, $juslintek_projects_tax);
        }
    }
}

// Clean up any orphaned prefixed post meta keys.
foreach (
    [
        '_juslintek_projects_project_id',
        '_juslintek_projects_assignee',
        '_juslintek_projects_due_date',
        '_juslintek_projects_priority',
    ] as $juslintek_projects_meta_key
) {
    delete_post_meta_by_key($juslintek_projects_meta_key);
}
