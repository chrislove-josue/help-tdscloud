<?php
// parser.php - Version Intelligente (Fallback vers L1 si pas de L2+)

function updateHelpCenterData($htmlPath, $outputPath) {
    if (!file_exists($htmlPath)) return false;

    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    // Chargement avec encodage UTF-8
    $dom->loadHTML('<?xml encoding="utf-8" ?>' . file_get_contents($htmlPath), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    
    $xpath = new DOMXPath($dom);
    $categories_data = [];

    // 1. On cible les catégories principales
    $catNodes = $xpath->query("//li[contains(@class, 'toctree-l1')]");

    foreach ($catNodes as $catNode) {
        $mainLink = $xpath->query("./a", $catNode)->item(0);
        if (!$mainLink) continue;

        $categoryName = trim($mainLink->textContent);
        $categorySlug = str_replace(['.htm', '.html'], '', basename($mainLink->getAttribute('href')));

        $category = [
            "name" => $categoryName,
            "slug" => $categorySlug,
            "articles" => []
        ];

        // 2. On cherche les enfants (l2, l3, l4)
        $artNodes = $xpath->query(".//li[contains(@class, 'toctree-l')]//a", $catNode);
        
        $tempArticles = [];
        foreach ($artNodes as $artLink) {
            $id = str_replace(['.htm', '.html'], '', basename($artLink->getAttribute('href')));
            
            // On ignore le lien qui est identique au slug de la catégorie (souvent le parent)
            if ($id === $categorySlug) continue;

            $tempArticles[] = [
                "id" => $id,
                "displayTitle" => trim($artLink->textContent),
                "cause" => "Guide Technique",
                "keywords" => ""
            ];
        }

        // 3. LOGIQUE DE FALLBACK
        if (empty($tempArticles)) {
            // Aucun enfant trouvé : La catégorie devient elle-même l'article
            $category['articles'][] = [
                "id" => $categorySlug,
                "displayTitle" => $categoryName,
                "cause" => "Sommaire",
                "keywords" => ""
            ];
        } else {
            // Des enfants existent : On les ajoute
            $category['articles'] = $tempArticles;
        }

        $categories_data[] = $category;
    }

    file_put_contents($outputPath, json_encode($categories_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    return true;
}

if(updateHelpCenterData('menu_structure.html', 'data.json')) {
    echo "✅ Synchronisation réussie. Les catégories sans enfants pointent désormais sur elles-mêmes.";
}