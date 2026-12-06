<?php declare(strict_types=1);

namespace Juslintek\Projects;

defined('ABSPATH') || exit;

/**
 * Read-only Kanban board renderer via the [juslintek_board] shortcode.
 */
final class Board {

    /** Register the board shortcodes (and legacy compat aliases). */
    public static function register_shortcode(): void {
        add_shortcode('juslintek_board', [__CLASS__, 'render']);
        add_shortcode('juslintek-board', [__CLASS__, 'render']);
        add_shortcode('gratis_board', [__CLASS__, 'render']);
        add_shortcode('gratis-board', [__CLASS__, 'render']);
    }

    /** Render a Kanban board grouped by task status. */
    public static function render(mixed $atts = [], string $content = '', string $tag = 'juslintek_board'): string {
        unset($content);
        $atts    = shortcode_atts(['project' => 0], $atts, '' !== $tag ? $tag : 'juslintek_board');
        $project = absint($atts['project']);

        $columns = '';
        foreach (ProjectSystem::STATUSES as $slug => $label) {
            $columns .= self::renderColumn($slug, $label, $project);
        }

        return '<div class="juslintek-board" style="display:flex;gap:16px;overflow-x:auto;align-items:flex-start">' . $columns . '</div>';
    }

    /** Render a single status column. */
    private static function renderColumn(string $slug, string $label, int $project): string {
        $query = [
            'post_type'   => ProjectSystem::CPT_TASK,
            // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_numberposts -- bounded board column.
            'numberposts' => 100,
            // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- board grouped by status taxonomy.
            'tax_query'   => [['taxonomy' => ProjectSystem::TAX_STATUS, 'field' => 'slug', 'terms' => $slug]],
        ];
        if ($project > 0) {
            // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- board scoped to a project.
            $query['meta_query'] = [['key' => ProjectSystem::META_PROJECT_ID, 'value' => $project]];
        }

        $tasks = get_posts($query);
        $cards = '';
        foreach ($tasks as $task) {
            $priority = (string) get_post_meta($task->ID, ProjectSystem::META_PRIORITY, true);
            $due      = (string) get_post_meta($task->ID, ProjectSystem::META_DUE_DATE, true);
            $cards   .= '<div class="juslintek-card" style="background:#fff;color:#0f172a;border:1px solid #e2e8f0;border-radius:8px;padding:10px;margin-bottom:10px">';
            $cards   .= '<strong style="color:inherit">' . esc_html($task->post_title) . '</strong>';
            if ($priority !== '') {
                $cards .= '<span class="juslintek-card-priority" style="display:inline-block;margin-left:6px;font-size:11px;color:#475569">' . esc_html(ucfirst($priority)) . '</span>';
            }
            if ($due !== '') {
                $cards .= '<div class="juslintek-card-due" style="font-size:12px;color:#475569;margin-top:4px">' . esc_html__('Due', 'juslintek-projects') . ' ' . esc_html($due) . '</div>';
            }
            $cards .= '</div>';
        }
        if ($cards === '') {
            $cards = '<p class="juslintek-board-empty" style="color:#475569;font-size:13px">' . esc_html__('No tasks.', 'juslintek-projects') . '</p>';
        }

        return '<div class="juslintek-board-col" style="min-width:240px;background:#f1f5f9;color:#0f172a;border-radius:10px;padding:12px">'
            . '<h3 style="margin:0 0 12px;font-size:14px;color:inherit">' . esc_html($label) . '</h3>'
            . $cards
            . '</div>';
    }
}
