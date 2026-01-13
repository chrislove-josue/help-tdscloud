<?php
// parser.php - Version : Un seul article par catégorie (toctree-l1)

function updateHelpCenterData($htmlPath, $outputPath) {
    if (!file_exists($htmlPath)) return false;

    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    // On charge le fichier avec l'encodage UTF-8 pour éviter les problèmes d'accents
    $dom->loadHTML('<?xml encoding="utf-8" ?>' . file_get_contents($htmlPath), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    
    $xpath = new DOMXPath($dom);
    $categories_data = [];

    // On cible uniquement les catégories de premier niveau
    $catNodes = $xpath->query("//li[contains(@class, 'toctree-l1')]");

    foreach ($catNodes as $catNode) {
        $link = $xpath->query("./a", $catNode)->item(0);
        if (!$link) continue;

        $title = trim($link->textContent);
        $href = $link->getAttribute('href');
        $id = str_replace(['.htm', '.html'], '', basename($href));

        // On crée la catégorie
        $category = [
            "name" => $title,
            "slug" => $id,
            "articles" => []
        ];

        // On ajoute l'élément toctree-l1 lui-même comme l'unique article de cette catégorie
        $category['articles'][] = [
            "id" => $id,
            "displayTitle" => $title,
            "cause" => "Guide Principal", // Label fixe car c'est l'unique article
            "keywords" => "" 
        ];

        $categories_data[] = $category;
    }

    // Sauvegarde en JSON
    file_put_contents($outputPath, json_encode($categories_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    return true;
}

// Exécution
if(updateHelpCenterData('menu_structure.html', 'data.json')) {
    echo "✅ Données synchronisées : Chaque catégorie 'toctree-l1' est devenue un article unique.";
} else {
    echo "❌ Erreur : Fichier source introuvable.";
}