<?php
// Run after WordPress loads with the plugin active, on a disposable installation.
$old = get_option('chl_custom_lang', null);
try {
    if (!has_filter('language_attributes', 'chl_change_html_lang_tag')) throw new Exception('Plugin language filter missing');
    update_option('chl_custom_lang', 'fr-CA');
    $actual = get_language_attributes();
    if (strpos($actual, 'lang="fr-CA"') === false) throw new Exception('Unexpected HTML language: ' . $actual);
    if (apply_filters('wpseo_locale', 'en_US') !== 'fr_CA') throw new Exception('Unexpected Open Graph locale');
    if (apply_filters('wpseo_schema_piece_language', 'en-US') !== 'fr-CA') throw new Exception('Unexpected schema language');
    echo "PASS: configured HTML language and SEO locale filters\n";
} finally {
    if ($old === null) delete_option('chl_custom_lang'); else update_option('chl_custom_lang', $old);
}
