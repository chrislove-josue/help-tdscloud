<?php
/**
 * TDS CLOUD – NAVIGATION LATÉRALE (MODULE)
 */

if (!isset($page_id)) {
    exit; // Sécurité : empêche l'accès direct
}

$target_url = "https://docs.plesk.com/fr-FR/obsidian/customer-guide/" . $page_id;
if (
    !str_contains($target_url, '.html') &&
    !str_contains($target_url, '.htm') &&
    !preg_match('/\.\d+$/', $target_url)
) {
    $target_url .= "/";
}

$options = [
    'http' => [
        'header' => "User-Agent: Mozilla/5.0 (TDSCloudBot)\r\n"
    ]
];

$html = @file_get_contents($target_url, false, stream_context_create($options));
if (!$html) {
    return;
}

libxml_use_internal_errors(true);
$dom = new DOMDocument('1.0', 'UTF-8');
$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
$xpath = new DOMXPath($dom);

$context_params =
    "&category=" . urlencode($category_display ?? '') .
    "&slug=" . urlencode($category_slug ?? '');

$nav_node = $xpath->query("//nav[contains(@class,'wy-nav-side')]")->item(0);
if (!$nav_node) {
    return;
}

$menu = $dom->saveHTML($nav_node);

// Réécriture des liens
$menu = preg_replace_callback(
    '/href="([^"]+)"/i',
    function ($m) use ($context_params) {
        $link = $m[1];
        if (str_starts_with($link, '#') || str_starts_with($link, 'http')) {
            return 'href="' . $link . '"';
        }
        $clean = str_replace(['.html', '.htm'], '', $link);
        return 'href="article.php?page=' . $clean . $context_params . '"';
    },
    $menu
);

echo $menu;
