<?php
/**
 * TDS CLOUD - CENTRE D'AIDE (ARTICLE)
 */

// 1. CONFIGURATION & PARAMÈTRES
$default_page = "démarrer-rapidement-avec-plesk.69259";
$page_id = isset($_GET['page']) ? $_GET['page'] : $default_page;

// RÉCUPÉRATION DE LA CATÉGORIE POUR LE RETOUR DYNAMIQUE
$category_display = isset($_GET['category']) ? $_GET['category'] : 'Rubrique';
$category_slug = isset($_GET['slug']) ? $_GET['slug'] : '';

$target_url = "https://docs.plesk.com/fr-FR/obsidian/customer-guide/" . $page_id;
if (!strpos($target_url, '.html') && !strpos($target_url, '.htm') && !preg_match('/\.\d+$/', $target_url)) {
    $target_url .= "/";
}

$local_images_folder = "http://localhost:8000/_images/";

/**
 * 2. RÉCUPÉRATION DU CONTENU
 */
$options = array('http' => array('header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n"));
$context = stream_context_create($options);
$html = @file_get_contents($target_url, false, $context);

$prev_link = "";
$next_link = "";

if (!$html) {
    $content = "<h1>Erreur 404</h1><p>Impossible de charger la page : $target_url pour le moment. Vous interagissez en tant que visiteur.</p>";
} else {
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
    $xpath = new DOMXPath($dom);

    // Préparation des paramètres pour conserver le contexte dans les liens
    $context_params = "&category=" . urlencode($category_display) . "&slug=" . urlencode($category_slug);

    // 1. EXTRACTION DE LA NAVIGATION (PRÉCÉDENT / SUIVANT)
    $nav_nodes = $xpath->query("//a[contains(@class, 'prev')] | //a[contains(@class, 'next')]");
    
    foreach ($nav_nodes as $nav) {
        $href = $nav->getAttribute('href');
        $clean_href = str_replace(['.htm', '.html'], '', $href);
        $label = trim($nav->nodeValue);

        if (strpos($nav->getAttribute('class'), 'prev') !== false) {
            $prev_link = '<a href="article.php?page=' . $clean_href . $context_params . '" class="nav-btn">← Précédent : ' . $label . '</a>';
        } else {
            $next_link = '<a href="article.php?page=' . $clean_href . $context_params . '" class="nav-btn">Suivant : ' . $label . ' →</a>';
        }
    }

    // 2. EXTRACTION DU CONTENU PRINCIPAL
    $node = $xpath->query("//div[contains(@class, 'document')]")->item(0);
    
    if ($node) {
        $content = $dom->saveHTML($node);

        // Traitement des images
        $content = preg_replace_callback('/<img[^>]+>/i', function($img_tag) use ($local_images_folder) {
            if (preg_match('/([^\/\s]+\.(?:png|jpg|jpeg|gif|webp))/i', $img_tag[0], $file_match)) {
                $filename = $file_match[1];
                return '<img src="' . $local_images_folder . $filename . '" class="responsive-img" alt="Doc Image">';
            }
            return '';
        }, $content);

        // Traitement des liens internes au texte (Conservation du slug et de la catégorie)
        $content = preg_replace_callback('/href="([^"]+)"/i', function($matches) use ($context_params) {
            $link = $matches[1];
            if (strpos($link, '#') === 0 || strpos($link, 'http') === 0 || strpos($link, 'mailto') === 0) {
                return 'href="' . $link . '"';
            }
            $clean_id = str_replace(['.htm', '.html'], '', $link);
            return 'href="article.php?page=' . $clean_id . $context_params . '"';
        }, $content);

        // Vidéos
        $content = str_replace(['<iframe', '</iframe>'], ['<div class="video-container"><iframe', '</iframe></div>'], $content);
    } else {
        $content = "Structure de page non reconnue.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($category_display); ?> - TDS CLOUD</title>
    <link rel="stylesheet" href="https://docs.plesk.com/static/css/main.css">
    <link rel="shortcut icon" href="_images/logo.ico" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: #f4f7f9; margin: 0; padding: 0; font-family: -apple-system, sans-serif; }
        .wrapper { background: #fff; max-width: 960px; margin: 20px auto; padding: 25px; border-radius: 8px; box-sizing: border-box; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); }
        .bottom-nav { display: flex; justify-content: space-between; margin-top: 40px; padding-top: 20px; border-top: 2px solid #eee; gap: 10px; }
        .nav-btn { background: #267bf1; color: white !important; padding: 10px 20px; border-radius: 5px; text-decoration: none !important; font-size: 14px; font-weight: bold; flex: 1; text-align: center; }
        .nav-btn:hover { background: #1a5bb8; }
        .responsive-img { display: block; max-width: 100%; height: auto; margin: 20px auto; border: 1px solid #eee; }
        .document table { display: block; width: 100%; overflow-x: auto; margin-bottom: 25px; }
        .video-container { position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; margin: 20px 0; background: #000; }
        .video-container iframe { position: absolute; top: 0; left: 0; width: 100% !important; height: 100% !important; }
        @media (max-width: 600px) { .bottom-nav { flex-direction: column; } .wrapper { padding: 15px; margin: 10px; } }
    </style>
</head>
<body>
    <header class="w-full sticky top-0 z-50 shadow-md bg-[#267bf1]">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex flex-col sm:flex-row justify-between items-center py-3 gap-4">
                <div class="w-full sm:w-auto flex justify-center sm:justify-start">
                    <a href="index.php">
                        <img src="./_images/03.png" class="w-32 sm:w-40 brightness-0 invert" alt="Logo TDS CLOUD">
                    </a>
                </div>
                
                <nav class="w-full sm:w-auto flex items-center justify-center sm:justify-end gap-6">
                    <a href="index.php" class="text-white hover:text-blue-200 font-medium text-sm">Accueil</a>
                    <a href="index.php?show_cat=<?php echo urlencode($category_slug); ?>" class="flex items-center text-white bg-white/10 px-4 py-2 rounded-lg hover:bg-white/20 transition-all font-bold text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <?php echo htmlspecialchars($category_display); ?>
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <div class="wrapper">
     <div class="text-sm text-gray-400 mb-6 flex items-center gap-2 overflow-hidden">
    <a href="index.php" class="hover:text-blue-600 transition-colors">Centre d'aide</a> 
    
    <span>/</span> 
    
    <a href="index.php?show_cat=<?php echo urlencode($category_slug); ?>" class="hover:text-blue-600 transition-colors font-semibold">
        <?php echo htmlspecialchars($category_display); ?>
    </a>

    <span>/</span>

    <span class="text-gray-500 truncate italic">
        Article #<?php echo htmlspecialchars($page_id); ?>
    </span>
</div>

        <div class="document">
            <?php echo $content; ?>
        </div>

        <div class="bottom-nav">
            <?php echo $prev_link; ?>
            <?php echo $next_link; ?>
        </div>
    </div>

    <footer class="bg-[#267bf1] text-white py-10 mt-10">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <p class="text-blue-100">&copy; 2026 TDS CLOUD. Tous droits réservés.</p>
        </div>
    </footer>
</body>
</html>