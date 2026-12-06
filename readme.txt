=== Juslintek Projects ===
Contributors: juslintek
Tags: project management, kanban, tasks, productivity
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Project management with Kanban boards and tasks inside WordPress.

== Description ==

Juslintek Projects adds private project and task management to WordPress with a read-only Kanban board shortcode.

**Features:**

* Private Projects (`jltek_project`) and Tasks (`jltek_task`) post types with REST exposure disabled
* Kanban board shortcode `[juslintek_board]` (optional `project` ID attribute) grouped by status columns (`To Do`, `In Progress`, `Review`, `Done`)
* Task metadata: linked project, assignee, priority (`low`, `normal`, `high`, `urgent`), and due date
* Configurable default task priority under **Projects -> Settings**
* WP-CLI commands (`wp juslintek-project tasks` and `wp juslintek-project add`)

== Installation ==

1. Upload the `juslintek-projects` folder to `/wp-content/plugins/`, or upload the plugin ZIP through **Plugins -> Add New**.
2. Activate **Juslintek Projects** from the **Plugins** menu in WordPress.
3. Create projects and tasks under **Projects**, and embed boards on any page with `[juslintek_board]`.

== Frequently Asked Questions ==

= How do I display a Kanban board on a page? =

Add the `[juslintek_board]` shortcode to any post or page. To scope the board to a single project, pass its ID: `[juslintek_board project="123"]`.

= Does this plugin make external HTTP requests? =

No. Juslintek Projects runs entirely locally and does not phone home or send telemetry.

= Where do I get support? =

Open an issue on the plugin's GitHub repository: https://github.com/juslintek/juslintek-projects.

== Changelog ==

= 1.0.0 =
* Initial public release.

== Upgrade Notice ==

= 1.0.0 =
Initial public release.
