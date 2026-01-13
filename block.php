<?php
$plesk_index_url = "https://docs.plesk.com/fr-FR/obsidian/customer-guide/d%C3%A9marrer-rapidement-avec-plesk.69259/";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $plesk_index_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
// Simule un vrai navigateur (Chrome sur Windows)
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36');
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$raw_html = curl_exec($ch);
curl_close($ch);

$categories_data = [];

if ($raw_html) {
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $raw_html);
    $xpath = new DOMXPath($dom);
    
    // Sélecteur ultra-précis pour la structure Plesk (wy-menu-vertical)
    $menu_links = $xpath->query("//div[contains(@class, 'wy-menu-vertical')]//li[contains(@class, 'toctree-l1')]/a");

    foreach ($menu_links as $link) {
        $cat_name = trim($link->nodeValue);
        $href = $link->getAttribute('href');
        $cat_slug = basename($href, '.htm');
        
        $articles = [];
        $parent_li = $link->parentNode;
        $sub_links = $xpath->query(".//li[contains(@class, 'toctree-l2')]/a", $parent_li);
        
        foreach ($sub_links as $sub) {
            $articles[] = [
                'id' => basename($sub->getAttribute('href'), '.htm'),
                'displayTitle' => trim($sub->nodeValue),
                'cause' => "Guide technique"
            ];
        }

        if (!empty($cat_name)) {
            $categories_data[] = [
                'name' => $cat_name,
                'slug' => $cat_slug,
                'articles' => $articles
            ];
        }
    }
}
?>