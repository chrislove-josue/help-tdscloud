<?php
$url = "https://docs.plesk.com/fr-FR/obsidian/customer-guide/d%C3%A9marrer-rapidement-avec-plesk.69259/";
$html = file_get_contents($url);

libxml_use_internal_errors(true);
$dom = new DOMDocument();
$dom->loadHTML($html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
$xpath = new DOMXPath($dom);

// Récupérer uniquement le contenu principal
$mainContent = $xpath->query('//div[contains(@class,"doc-content")]'); // adapter la classe exacte
$cleanContent = '';
if($mainContent->length > 0){
    $cleanContent = $dom->saveHTML($mainContent->item(0));
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Documentation Plesk Nettoyée</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans p-6">
    <div class="max-w-4xl mx-auto bg-white shadow-md rounded-lg p-6 space-y-4">
        <?php echo $cleanContent; ?>
    </div>
</body>
</html>
