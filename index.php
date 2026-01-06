<?php
$url = "https://docs.plesk.com/fr-FR/obsidian/customer-guide/d%C3%A9marrer-rapidement-avec-plesk.69259/";
$html = file_get_contents($url);

// Charger le HTML
libxml_use_internal_errors(true);
$dom = new DOMDocument();
$dom->loadHTML($html);
$xpath = new DOMXPath($dom);

// Supprimer le header
$headers = $xpath->query('//header');
foreach ($headers as $header) {
    $header->parentNode->removeChild($header);
}

// Supprimer le footer
$footers = $xpath->query('//footer');
foreach ($footers as $footer) {
    $footer->parentNode->removeChild($footer);
}

// Extraire le <body> du contenu nettoyé
$body = $dom->getElementsByTagName('body')->item(0);
$cleanContent = '';
foreach ($body->childNodes as $child) {
    $cleanContent .= $dom->saveHTML($child);
}

// Affichage final avec Tailwind CSS
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Documentation Plesk Nettoyée</title>
    <!-- CDN Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans p-6">
    <div class="max-w-4xl mx-auto bg-white shadow-md rounded-lg p-6">
        <?php echo $cleanContent; ?>
    </div>
</body>
</html>
