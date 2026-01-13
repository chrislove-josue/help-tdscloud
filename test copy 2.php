<?php
$url = "https://docs.plesk.com/fr-FR/obsidian/customer-guide/sites-web-et-domaines/restreindre-l%E2%80%99acc%C3%A8s-au-contenu.65152/";
$local_base = "http://localhost:8000/images/";

$options = array('http' => array('header' => "User-Agent: Mozilla/5.0\r\n"));
$context = stream_context_create($options);
$html = file_get_contents($url, false, $context);

// On extrait uniquement la partie document pour éviter les scripts inutiles
preg_match('/<div class="document">(.*?)<\/div>/s', $html, $matches);
$content = isset($matches[1]) ? $matches[1] : $html;

/**
 * LA MAGIE DE LA REGEX :
 * On cherche toutes les balises <img> qui ont un data-src ou un src
 * On capture le nom du fichier image (ex: 69156.png)
 */
$content = preg_replace_callback('/<img[^>]+>/i', function($img_tag) use ($local_base) {
    // 1. On cherche le nom du fichier dans data-src ou src
    if (preg_match('/([^\/\s]+\.(?:png|jpg|jpeg|gif|webp))/i', $img_tag[0], $file_match)) {
        $filename = $file_match[1];
        $new_url = $local_base . $filename;
        
        // 2. On reconstruit une balise IMG toute propre et simple
        return '<img src="' . $new_url . '" style="display:block; width:100%; height:auto; margin:20px 0; border:1px solid #ddd;" alt="Image documentation">';
    }
    // Si on ne trouve pas d'image valide, on supprime la balise pour ne pas avoir de "carré vide"
    return '';
}, $content);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Affichage Local Garanti</title>
    <style>
        body { background:#f4f4f4; font-family: sans-serif; padding: 20px; }
        .wrapper { background:#fff; max-width:800px; margin:auto; padding:20px; border-radius:8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        img { min-height: 50px; background: #eee; }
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