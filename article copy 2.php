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
        
          <!-- Section conseils -->
          <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl shadow border border-blue-200 p-5 sm:p-6 lg:p-8 fade-in-up">
            <div class="flex items-start">
              <svg class="w-6 h-6 text-blue-600 mr-4 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.73 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
              </svg>
              <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Conseils et informations importantes</h3>
                <p class="text-gray-700 mb-4">
                  Si ces étapes ne résolvent pas votre problème, contactez notre support technique en fournissant la référence suivante :
                  <span id="article-id-large" class="font-mono bg-blue-200 text-blue-800 px-3 py-1 rounded font-bold ml-2">
                    ART-000
                  </span>
                </p>
                <div class="bg-white rounded-lg p-4 border border-blue-200">
                  <p class="text-sm text-gray-600 flex items-start">
                    <svg class="w-4 h-4 text-blue-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>
                      <strong>Note :</strong> Gardez cette référence à portée de main lorsque vous contactez le support. Elle permettra aux techniciens de retrouver rapidement votre dossier et de vous apporter une solution adaptée.
                    </span>
                  </p>
                </div>
              </div>
            </div>
          </div>
          <!-- Section feedback -->
          <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-5 sm:p-6 lg:p-8 mb-6 lg:mb-8 fade-in-up">
            <h3 class="text-lg font-semibold mb-6 text-gray-800 flex items-center">
              <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
              </svg>
              Ce problème est-il résolu ?
            </h3>
            
            <div class="flex flex-col sm:flex-row gap-4">
              <a href="https://tdscloud.cloud/services"
                 target="_blank"
                 class="btn-hover-effect flex-1 bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-4 hover:from-green-600 hover:to-green-700 rounded-xl text-center font-medium text-sm sm:text-base flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Oui, problème résolu
              </a>
              
                 <a href="choix-canal.html?cat=<?php echo urlencode($category_slug); ?>&id=<?php echo urlencode($page_id); ?>&title=<?php echo urlencode($category_display); ?>&categoryName=<?php echo urlencode($category_display); ?>" 
   class="btn-hover-effect flex-1 border-2 border-blue-600 text-blue-600 hover:bg-blue-50 px-6 py-4 rounded-xl text-center font-medium text-sm sm:text-base flex items-center justify-center">
  <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
  </svg>
  Non, contacter le support
</a>
            </div>
          </div>

    </div>

    
    <footer class="bg-[#267bf1] text-white py-10 mt-10">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <p class="text-blue-100">&copy; 2026 TDS CLOUD. Tous droits réservés.</p>
        </div>
    </footer>
</body>
</html>