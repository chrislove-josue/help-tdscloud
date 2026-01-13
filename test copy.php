<?php
$url = "https://docs.plesk.com/fr-FR/obsidian/customer-guide/prise-en-charge-nodejs.76652/";
$local_base = "http://localhost:8000/_images/";

$options = array('http' => array('header' => "User-Agent: Mozilla/5.0\r\n"));
$context = stream_context_create($options);
$html = file_get_contents($url, false, $context);

$dom = new DOMDocument();
libxml_use_internal_errors(true);
$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
$xpath = new DOMXPath($dom);

$node = $xpath->query("//div[contains(@class, 'document')]")->item(0);
$content = $node ? $dom->saveHTML($node) : "Contenu introuvable.";

// Traitement des images
$content = preg_replace_callback('/<img[^>]+>/i', function($img_tag) use ($local_base) {
    if (preg_match('/([^\/\s]+\.(?:png|jpg|jpeg|gif|webp))/i', $img_tag[0], $file_match)) {
        $filename = $file_match[1];
        $new_url = $local_base . $filename;
        return '<img src="' . $new_url . '" class="responsive-img" alt="Documentation">';
    }
    return '';
}, $content);

$content = str_replace('href="/', 'href="https://docs.plesk.com/', $content);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Documentation Plesk Mobile-Friendly</title>
    <link rel="stylesheet" href="https://docs.plesk.com/static/css/main.css">
    
    <style>
        /* 1. Base Responsive */
        body { 
            background: #f0f2f5; 
            margin: 0; 
            padding: 10px; 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .wrapper { 
            background: #fff; 
            max-width: 1000px; 
            margin: 0 auto; 
            padding: 20px; 
            border-radius: 8px; 
            box-sizing: border-box; /* Inclus le padding dans la largeur */
            overflow-x: hidden; /* Empêche le scroll horizontal du wrapper */
        }

        /* 2. Images Responsives */
        .responsive-img { 
            display: block !important; 
            max-width: 100% !important; 
            height: auto !important; 
            margin: 15px auto !important;
            border-radius: 4px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        /* 3. Correction des Tableaux (Le point noir du mobile) */
        .document table {
            display: block !important;
            width: 100% !important;
            overflow-x: auto !important; /* Ajoute un scroll interne si le tableau est trop large */
            white-space: nowrap;
            margin-bottom: 20px;
        }

        /* 4. Ajustements spécifiques Mobile */
        @media (max-width: 768px) {
            body { padding: 5px; }
            .wrapper { padding: 15px; border-radius: 0; }
            
            /* Ajustement de la taille des titres */
            .document h1 { font-size: 1.5rem !important; }
            .document h2 { font-size: 1.3rem !important; }
            
            /* On force les éléments préformatés (code) à ne pas casser la largeur */
            pre, code {
                white-space: pre-wrap !important;
                word-wrap: break-word !important;
                font-size: 13px !important;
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