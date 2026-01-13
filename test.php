<?php
/**
 * CONFIGURATION
 */
// Page par défaut si aucune page n'est précisée dans l'URL
$default_page = "prise-en-charge-nodejs.76652";
$page_id = isset($_GET['page']) ? $_GET['page'] : $default_page;

// Si l'ID reçu est juste un nombre (ex: 74105), on le traite, 
// sinon on utilise le chemin complet.
$target_url = "https://docs.plesk.com/fr-FR/obsidian/customer-guide/" . $page_id;
if (!strpos($target_url, '.html') && !strpos($target_url, '.htm') && !preg_match('/\.\d+$/', $target_url)) {
    $target_url .= "/";
}

$local_images_folder = "http://localhost:8000/_images/";

/**
 * RÉCUPÉRATION DU CONTENU
 */
$options = array('http' => array('header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n"));
$context = stream_context_create($options);
$html = @file_get_contents($target_url, false, $context);

if (!$html) {
    $content = "<h1>Erreur 404</h1><p>Impossible de charger la page : $target_url</p>";
} else {
    // Extraction de la zone "document"
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
    $xpath = new DOMXPath($dom);
    $node = $xpath->query("//div[contains(@class, 'document')]")->item(0);
    
    if ($node) {
        $content = $dom->saveHTML($node);

        /**
         * 1. TRAITEMENT DES IMAGES -> Dossier local _images/
         */
        $content = preg_replace_callback('/<img[^>]+>/i', function($img_tag) use ($local_images_folder) {
            if (preg_match('/([^\/\s]+\.(?:png|jpg|jpeg|gif|webp))/i', $img_tag[0], $file_match)) {
                $filename = $file_match[1];
                return '<img src="' . $local_images_folder . $filename . '" class="responsive-img" alt="Doc Image">';
            }
            return '';
        }, $content);

        /**
         * 2. TRAITEMENT DES LIENS -> Navigation locale
         */
        $content = preg_replace_callback('/href="([^"]+)"/i', function($matches) {
            $link = $matches[1];

            // On ignore les ancres et les liens absolus externes
            if (strpos($link, '#') === 0 || strpos($link, 'http') === 0 || strpos($link, 'mailto') === 0) {
                return 'href="' . $link . '"';
            }

            // Nettoyage de l'ID pour la navigation locale
            // Transforme "74105.htm" ou "chemin/page.74105" en "test.php?page=..."
            $clean_id = str_replace(['.htm', '.html'], '', $link);
            return 'href="test.php?page=' . $clean_id . '"';
        }, $content);

        /**
         * 3. RESPONSIVE VIDÉOS
         */
        $content = str_replace('<iframe', '<div class="video-container"><iframe', $content);
        $content = str_replace('</iframe>', '</iframe></div>', $content);
    } else {
        $content = "Structure de page non reconnue.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>Documentation Plesk Locale</title>
    <link rel="stylesheet" href="https://docs.plesk.com/static/css/main.css">
    <style>
        /* --- STYLE RESPONSIVE GLOBAL --- */
        body { 
            background: #f4f7f9; 
            margin: 0; 
            padding: 10px; 
            font-family: -apple-system, system-ui, sans-serif; 
        }

        .wrapper { 
            background: #fff; 
            max-width: 960px; 
            margin: 0 auto; 
            padding: 25px; 
            border-radius: 8px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            box-sizing: border-box;
        }

        /* Images fluides */
        .responsive-img { 
            display: block !important; 
            max-width: 100% !important; 
            height: auto !important; 
            margin: 20px auto !important; 
            border: 1px solid #eee;
            border-radius: 5px;
        }

        /* Tableaux scrollables sur mobile */
        .document table { 
            display: block !important; 
            width: 100% !important; 
            overflow-x: auto !important; 
            margin-bottom: 25px; 
            border-collapse: collapse;
        }

        /* Conteneur Vidéo 16:9 */
        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            margin: 20px 0;
            background: #000;
        }
        .video-container iframe {
            position: absolute;
            top: 0; left: 0; width: 100% !important; height: 100% !important;
        }

        /* Liens */
        .document a { 
            color: #007bff; 
            text-decoration: none; 
            border-bottom: 1px solid rgba(0,123,255,0.2); 
        }
        .document a:hover { border-bottom: 1px solid #007bff; }

        /* Ajustements mobiles */
        @media (max-width: 600px) {
            .wrapper { padding: 15px; border-radius: 0; }
            h1 { font-size: 1.6em !important; }
            pre, code { 
                white-space: pre-wrap !important; 
                word-wrap: break-word !important; 
                font-size: 13px !important; 
                background: #f8f9fa;
                display: block;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="document">
            <?php echo $content; ?>
        </div>
    </div>
</body>
</html>