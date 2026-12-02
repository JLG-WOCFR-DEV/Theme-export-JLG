<?php
// Run against a WordPress test site with: wp eval-file tests/integration/astra-smoke.php
if (!defined('WP_CLI') || !WP_CLI) {
    exit;
}

require_once ABSPATH . 'wp-admin/includes/plugin.php';
if (get_template() !== 'astra') {
    WP_CLI::error('Activate Astra or an Astra child theme before running this check.');
}

$loaded = false;
foreach (get_plugins() as $file => $metadata) {
    if (basename($file) === 'theme-export-jlg.php' && is_plugin_active($file)) {
        $loaded = true;
        break;
    }
}
if (!$loaded || !(class_exists('TEJLG_Export_Process') && is_subclass_of('TEJLG_Export_Process', 'TEJLG_Background_Process'))) {
    WP_CLI::error('Theme-export-JLG did not initialize under Astra.');
}
WP_CLI::success('Theme-export-JLG initialized under Astra.');
