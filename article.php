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

    //  EXTRACTION DU CONTENU PRINCIPAL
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
    <script type="text/javascript">
  function googleTranslateElementInit() {
    new google.translate.TranslateElement({
      pageLanguage: 'fr',
      includedLanguages: 'fr,en,fon',
      autoDisplay: false
    }, 'google_translate_element');
  }

  function changeLanguage(langCode) {
    const selectEl = document.querySelector('#google_translate_element select');
    if (selectEl) {
      selectEl.value = langCode;
      selectEl.dispatchEvent(new Event('change'));
    }
  }

  // --- LE BLOQUEUR AGRESSIF ---
  const observer = new MutationObserver(() => {
    // 1. Supprime l'iframe de la barre
    const frame = document.querySelector('.goog-te-banner-frame');
    if (frame) frame.remove();

    // 2. Réinitialise le body à chaque changement
    if (document.body.style.top !== "0px") {
      document.body.style.top = "0px";
    }
  });

  // Lance la surveillance sur tout le document
  observer.observe(document.documentElement, {
    attributes: true,
    childList: true,
    subtree: true
  });
</script>

    <script
      type="text/javascript"
      src="element.js"
    ></script>
  
    <style>
  /* Masquage forcé de l'iframe Google */
  iframe[id=":1.container"], 
  .goog-te-banner-frame, 
  #goog-gt-tt {
    display: none !important;
    visibility: hidden !important;
    height: 0 !important;
  }

  /* Empêche Google de créer un décalage blanc en haut */
  html, body {
    top: 0 !important;
    position: relative !important;
    margin-top: 0 !important;
  }

  /* Cache le texte "Original" qui apparait au survol */
  .goog-tooltip, .goog-tooltip:hover {
    display: none !important;
  }
</style>
</head>
<body>
    <header class="w-full sticky top-0 z-50 shadow-md ">
        <div class="max-w-6xl mx-auto px-4 bg-[#267bf1]">
            <div class="flex flex-col sm:flex-row justify-between items-center py-3 gap-4">
                <div class="w-full sm:w-auto flex justify-center sm:justify-start">
                    <a href="index.php">
                        <img src="./_images/03.png" class="w-32 sm:w-40 brightness-0 invert" alt="Logo TDS CLOUD">
                    </a>
                </div>
                
             <nav class="w-full sm:w-auto flex flex-col sm:flex-row items-center justify-center sm:justify-end gap-4 sm:gap-6">
        <div class="flex items-center gap-4 sm:gap-6">
          <a href="index.php" class="hover:text-blue-200 font-medium transition-colors duration-200 text-sm sm:text-base text-white">Accueil</a>
          <a target="_blank" href="https://tdscloud.cloud/" class="hover:text-blue-200 font-medium transition-colors duration-200 text-sm sm:text-base text-white">Nos services</a>
        </div>
        
        <div class="relative inline-block text-gray-800">
          <select onchange="changeLanguage(this.value)" class="appearance-none bg-white border border-gray-300 rounded-lg px-6 py-1.5 pr-8 cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-400 text-sm font-medium">
            <option value="fr">🇫🇷 Français</option>
            <option value="en">🇺🇸 English</option>
            <option value="fon">🇧🇯 Fon</option>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-600">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"></path></svg>
          </div>
        </div>

        <div id="google_translate_element" style="display:none"></div>
         <a href="index.php?show_cat=<?php echo urlencode($category_slug); ?>" class="flex items-center text-white bg-white/10 px-4 py-2 rounded-lg hover:bg-white/20 transition-all font-bold text-sm">
                       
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

<div class="py-4">
     <a href="index.php?show_cat=<?php echo urlencode($category_slug); ?>" class="flex items-center text-black bg-white/10 px-4 py-2 rounded-lg hover:bg-white/20 transition-all font-bold text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <?php echo htmlspecialchars($category_display); ?>
                    </a>
</div>
        <div class="document">
            <?php echo $content; ?>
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

   <footer class="bg-[#267bf1] max-w-6xl mx-auto text-white pt-12 pb-6">
  <div class="max-w-6xl mx-auto px-4">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-10">
      
      <div class="flex flex-col items-center md:items-start text-center md:text-left">
        <img 
          src="./_images/03.png" 
          class="w-32 mb-4" 
          alt="Logo TDS CLOUD"
          style="filter: brightness(0) invert(1);"
        >
        <p class="text-blue-100 text-sm leading-relaxed max-w-xs">
          Votre partenaire de confiance pour l'hébergement cloud, les emails professionnels et les solutions VPS haute performance au Bénin et à l'international.
        </p>
      </div>

      <div class="flex flex-col items-center md:items-start text-center md:text-left">
        <h4 class="text-lg font-bold mb-4 border-b-2 border-white/20 pb-1">Liens Rapides</h4>
        <ul class="space-y-2 text-blue-50 text-sm">
          <li><a href="index.html" class="hover:text-white transition-colors underline-offset-4 hover:underline">Accueil du Centre d'Aide</a></li>
          <li><a href="category.html" class="hover:text-white transition-colors underline-offset-4 hover:underline">Toutes les FAQ</a></li>
          <li><a href="https://tdscloud.cloud/tds_sys/billing/index.php?rp=/login" class="hover:text-white transition-colors underline-offset-4 hover:underline">Espace Client TDS</a></li>
          <li><a href="https://technodatasolutions.bj" class="hover:text-white transition-colors underline-offset-4 hover:underline">Qui sommes nous</a></li>
        </ul>
      </div>

      <div class="flex flex-col items-center md:items-start text-center md:text-left">
        <h4 class="text-lg font-bold mb-4 border-b-2 border-white/20 pb-1">Support Technique</h4>
        <p class="text-blue-50 text-sm mb-3">Besoin d'aide supplémentaire ?</p>
        <div class="flex flex-col gap-3">
          <a href="mailto:support@tdscloud.cloud" class="flex items-center gap-2 bg-white/10 hover:bg-white/20 px-4 py-2 rounded-lg transition-all text-sm border border-white/10">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            support@tdscloud.cloud
          </a>
          <a href="https://wa.me/22991435555" target="_blank" class="flex items-center gap-2 bg-green-500/80 hover:bg-green-500 px-4 py-2 rounded-lg transition-all text-sm">
             <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.72.94 3.659 1.437 5.63 1.438h.004c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
              Support via WhatsApp
          </a>
        </div>
      </div>
    </div>

    <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-blue-200 gap-4">
      <p>&copy; 2026 TDS CLOUD. Tous droits réservés.</p>
      <div class="flex gap-6">
        <a href="#" class="hover:text-white transition-colors">Mentions Légales</a>
        <a href="#" class="hover:text-white transition-colors">Confidentialité</a>
      </div>
    </div>
  </div>
</footer>
</body>
</html>