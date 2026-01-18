<?php
// parser.php - Groupement par catégories de l'image

function updateHelpCenterData($htmlPath, $outputPath) {
    if (!file_exists($htmlPath)) return false;

    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="utf-8" ?>' . file_get_contents($htmlPath), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    $xpath = new DOMXPath($dom);

    // Définition des 7 catégories cibles et les mots-clés pour le tri
    $structure = [
        "guide-demarrage" => ["name" => "Guide Démarrage", "keywords" => ["about", "démarrer", "plesk"], "articles" => []],
        "facturation"     => ["name" => "Compte & Facturation", "keywords" => ["client", "abonnement", "statistiques", "69297"], "articles" => []],
        "hebergement"     => ["name" => "Hébergement & Site Web", "keywords" => ["contenu", "sitejet", "ftp", "69349", "69462"], "articles" => []],
        "domaine-dns"     => ["name" => "Domaine & DNS", "keywords" => ["dns", "domaine", "69429"], "articles" => []],
        "emails"          => ["name" => "E-mails professionnels", "keywords" => ["mail", "messagerie", "69551"], "articles" => []],
        "vps-cloud"       => ["name" => "VPS & Cloud", "keywords" => ["vps", "cloud", "virtuel", "git", "ruby", "node"], "articles" => []],
        "securite-ssl"    => ["name" => "Sécurité & SSL", "keywords" => ["ssl", "certificat", "sécuriser", "65158"], "articles" => []]
    ];

    $nodes = $xpath->query("//li[contains(@class, 'toctree-l')]//a");

    foreach ($nodes as $node) {
        $title = trim($node->textContent);
        $href = $node->getAttribute('href');
        $id = str_replace(['.htm', '.html'], '', basename($href));
        
        // On cherche dans quelle catégorie ranger cet article
        $assigned = false;
        foreach ($structure as $key => &$cat) {
            foreach ($cat['keywords'] as $kw) {
                if (stripos($title, $kw) !== false || stripos($id, $kw) !== false) {
                    $cat['articles'][] = [
                        "id" => $id,
                        "displayTitle" => $title,
                        "cause" => "Aide Technique"
                    ];
                    $assigned = true;
                    break 2;
                }
            }
        }
    }

    // Nettoyage : suppression des doublons et des catégories vides
    $final_data = [];
    foreach ($structure as $key => $data) {
        if (!empty($data['articles'])) {
            // Supprimer les doublons d'ID dans une même catégorie
            $temp = [];
            $unique_articles = [];
            foreach ($data['articles'] as $art) {
                if (!in_array($art['id'], $temp)) {
                    $temp[] = $art['id'];
                    $unique_articles[] = $art;
                }
            }
            $final_data[] = [
                "name" => $data['name'],
                "slug" => $key,
                "articles" => $unique_articles
            ];
        }
    }

    file_put_contents($outputPath, json_encode($final_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    return true;
}

if(updateHelpCenterData('menu_structure.html', 'data.json')) {
    echo "✅ Les 7 catégories sont synchronisées.";
}