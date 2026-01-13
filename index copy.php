<?php
/**
 * TDS CLOUD - CENTRE D'AIDE (INDEX)
 * Version Dynamique avec Moteur de Recherche Intelligent
 */

// 1. DICTIONNAIRE DE SYNONYMES
$synonyms = [
  "paiement" => ["facture", "facturation", "payer", "argent", "abonnement", "achat", "renouvellement", "règlement", "cb", "carte", "virement", "reçu", "moyen", "transaction", "mode de paiement", "tarif", "prix", "coût", "montant", "remboursement", "annulation", "résiliation", "souscription", "abonner", "subscription" ,"billing", "payment", "invoice", "renewal", "refund", "cancellation", "subscription", "pricing", "cost", "amount", "momo", "mobile money"],
  "facture" => ["paiement", "reçu", "historique", "comptabilité", "tva", "imposition", "document", "archive", "pdf", "édition", "émission", "détail", "montant"],
  "cpanel" => ["panel", "gestion", "interface", "administration", "hébergement", "outils", "whm", "dashboard", "tableau de bord", "console"],
  "tableau de bord" => ["dashboard", "console", "espace client", "accueil", "interface", "gestion", "panel", "administration", "outils", "hébergement", "whm", "cpanel", "espace"],
  "vps" => ["serveur", "machine", "virtuel", "dédié", "hosting", "instance", "cloud", "vm", "root", "ssh", "kvm", "projet", "performance", "ressources", "scalabilité", "scalable", "serveurs", "serveur dédié", "serveur virtuel", "cloud vps", "vps cloud", "virtual private server"],
  "hébergement" => ["site", "web", "ftp", "fichiers", "hébergeur", "hosting", "espace", "stockage", "données", "pages", "internet", "site web", "héberger", "hébergement web", "hébergement cloud", "hosting web", "hosting cloud" ,"web hosting"],
  "domaine" => ["ndd", "nom de domaine", "dns", "extension", "url", "adresse", "transfert", "enregistrement", "sous-domaine", "sous domaine", "domain name", "domain transfer", "domain registration", "domaines", "transferer un domaine", "enregistrer un domaine", "sousdomaines"],
  "sécurité" => ["https", "ssl", "certificat", "protection", "password", "mot de passe", "hacking", "sécuriser", "firewall"],
  "ssl" => ["https", "certificat", "cadenas", "sécurité", "tls", "chiffrement", "secure", "https secure", "ssl certificate", "ssl certificat", "secure socket layer"],
  "mail" => ["email", "courriel", "messagerie", "outlook", "boite", "webmail", "smtp", "imap", "pop3", "envoyer", "recevoir", "adresse", "compte", "messager", "messagerie professionnelle", "e-mail", "e-mails", "e mail", "e mails", "professional email", "business email", "web mail", "webmail"],
  "webmail" => ["mail", "email", "courriel", "messagerie", "outlook", "boite", "smtp", "imap", "pop3", "envoyer", "recevoir", "adresse", "compte", "messager", "messagerie professionnelle", "e-mail", "e-mails", "e mail", "e mails", "professional email", "business email", "web mail"],
  "problème" => ["erreur", "panne", "dysfonctionnement", "bug", "souci", "aide", "bloqué", "marche pas", "assistance"],
  "connexion" => ["connecter", "log", "accès", "login", "identifiant", "entrer", "perdu", "identifiants"],
  "configuration" => ["paramètres", "réglages", "setup", "installation", "configurer", "personnalisation", "customisation", "options" ,"settings", "preferences", "setup", "installation"],
  "performance" => ["vitesse", "rapidité", "optimisation", "lenteur", "accélérer", "améliorer", "speed", "optimization", "slowdown" ],
  "modifier" => ["changer", "editer", "éditer", "actualiser", "rectifier", "mise à jour", "personnaliser", "paramétrer", "update", "edit", "change", "modify"],
  "changer" => ["modifier", "remplacer", "editer", "basculer", "actualiser", "rectifier", "mise à jour", "personnaliser", "paramétrer", "update", "edit", "change", "modify" ],
];

// 2. CHARGEMENT DYNAMIQUE DES DONNÉES (Générées par parser.php)
$jsonFile = 'data.json';
$categories_data = [];
if (file_exists($jsonFile)) {
    $categories_data = json_decode(file_get_contents($jsonFile), true);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Centre d'Aide – TDS CLOUD</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .category-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .category-card:hover { transform: translateY(-5px); border-color: #267bf1; box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1); }
    #suggestions { max-height: 450px; overflow-y: auto; scrollbar-width: thin; }
    .suggestion-item.selected { background-color: #eff6ff; border-left: 4px solid #267bf1; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .fade-in { animation: fadeIn 0.3s ease-out forwards; }
  </style>
</head>
<body class="bg-gray-50 text-black min-h-screen font-sans">

<header class="w-full sticky top-0 z-50 shadow-md bg-[#267bf1] p-3">
  <div class="max-w-6xl mx-auto flex justify-between items-center text-white">
    <a href="index.php"><img src="./_images/03.png" class="w-32 brightness-0 invert" alt="TDS CLOUD"></a>
    <nav class="flex gap-4 items-center">
        <a href="index.php" class="font-bold border-b-2 border-white px-2">Aide</a>
        <a href="https://tdscloud.cloud" target="_blank" class="bg-white text-[#267bf1] px-4 py-1.5 rounded-full text-sm font-bold hover:bg-blue-50 transition-colors">Espace Client</a>
    </nav>
  </div>
</header>

<main class="max-w-6xl mx-auto px-4 py-12">
  
  <div class="relative max-w-3xl mx-auto mb-16">
    <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
      <svg class="h-6 w-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
    </div>
    
    <input id="search" type="text" autocomplete="off" 
           placeholder="Besoin d'aide ? (ex: facture, mail, ssl...)" 
           class="w-full p-6 pl-16 pr-32 rounded-3xl border-2 border-gray-100 outline-none focus:border-blue-400 shadow-xl text-lg transition-all">
    
    <div id="search-count-badge" class="absolute right-5 top-1/2 -translate-y-1/2 hidden group">
        <span id="search-count" class="bg-blue-100 text-blue-600 text-xs font-black px-3 py-2 rounded-full border border-blue-200">
            0 résultats
        </span>
    </div>

    <div id="suggestions" class="absolute left-0 right-0 mt-3 bg-white border border-gray-100 rounded-2xl shadow-2xl hidden z-50 overflow-hidden border-t-0"></div>
  </div>

  <div id="back-to-categories" class="hidden mb-8">
    <button onclick="showCategories()" class="group text-blue-600 font-bold flex items-center hover:text-blue-800 transition-colors bg-blue-50 px-6 py-2.5 rounded-full shadow-sm">
      <svg class="w-5 h-5 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
      Retour aux rubriques
    </button>
  </div>

  <div id="category-header" class="hidden mb-10 fade-in">
    <h2 id="selected-category-name" class="text-4xl font-black text-gray-800 tracking-tight"></h2>
    <div class="h-2 w-20 bg-blue-500 mt-4 rounded-full"></div>
  </div>

  <div id="categories-view" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php if (empty($categories_data)): ?>
        <div class="col-span-full p-12 text-center bg-white rounded-3xl border-2 border-dashed border-gray-200">
            <p class="text-gray-400">Aucune donnée disponible. Veuillez lancer le <strong>parser.php</strong>.</p>
        </div>
    <?php else: ?>
        <?php foreach ($categories_data as $cat): ?>
        <div onclick="showCategoryArticles('<?php echo addslashes($cat['slug']); ?>')" 
             class="category-card bg-white p-8 rounded-3xl border-2 border-gray-50 shadow-sm cursor-pointer border-l-8 border-l-[#267bf1] flex flex-col h-full">
          <h3 class="text-xl font-extrabold text-gray-800 mb-2"><?php echo $cat['name']; ?></h3>
          <p class="text-gray-400 text-sm italic mb-6"><?php echo count($cat['articles']); ?> guides disponibles</p>
          <div class="mt-auto flex items-center text-[#267bf1] text-xs font-black uppercase tracking-widest">
            Explorer <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <div id="articles-view" class="hidden grid grid-cols-1 md:grid-cols-2 gap-6 fade-in"></div>

</main>

<script>
// Injection des données PHP vers JS
const allData = { 
    categories: <?php echo json_encode($categories_data); ?>,
    synonyms: <?php echo json_encode($synonyms); ?>
};

const searchInput = document.getElementById('search');
const suggestions = document.getElementById('suggestions');
const countBadge = document.getElementById('search-count-badge');
const countText = document.getElementById('search-count');
let selectedIndex = -1;

/**
 * LOGIQUE DE RECHERCHE
 */
searchInput.addEventListener('input', () => {
    const val = searchInput.value.toLowerCase().trim();
    suggestions.innerHTML = '';
    selectedIndex = -1;

    if (val.length < 2) {
        suggestions.classList.add('hidden');
        countBadge.classList.add('hidden');
        return;
    }

    // Gestion des synonymes
    let searchTerms = [val];
    for (let key in allData.synonyms) {
        if (key.includes(val) || allData.synonyms[key].some(s => s.includes(val))) {
            searchTerms.push(key);
            searchTerms = [...searchTerms, ...allData.synonyms[key]];
        }
    }
    const uniqueTerms = [...new Set(searchTerms)];

    let foundCount = 0;
    let seenIds = new Set();

    allData.categories.forEach(cat => {
        cat.articles.forEach(art => {
            if (seenIds.has(art.id)) return;

            const textToSearch = `${art.displayTitle} ${art.cause} ${art.keywords} ${cat.name}`.toLowerCase();
            const isMatch = uniqueTerms.some(term => textToSearch.includes(term));

            if (isMatch) {
                foundCount++;
                seenIds.add(art.id);

                // Highlight du texte saisi
                let displayTitle = art.displayTitle;
                const regex = new RegExp(`(${val})`, 'gi');
                displayTitle = displayTitle.replace(regex, '<span class="text-blue-600 font-black">$1</span>');

                const div = document.createElement('div');
                div.className = "p-5 hover:bg-blue-50 cursor-pointer border-b border-gray-50 bg-white suggestion-item flex justify-between items-center transition-colors";
                div.innerHTML = `
                    <div class="pr-4">
                        <div class="font-bold text-gray-800 text-base">${displayTitle}</div>
                        <div class="text-[10px] text-gray-400 uppercase mt-1 tracking-widest font-bold">${cat.name}</div>
                    </div>
                    <span class="shrink-0 text-[10px] bg-blue-100 text-[#267bf1] px-3 py-1 rounded-full font-black uppercase shadow-sm">${art.cause}</span>
                `;
                
                const targetUrl = `article.php?category=${encodeURIComponent(cat.name)}&slug=${encodeURIComponent(cat.slug)}&page=${art.id}`;
                div.onclick = () => window.location.href = targetUrl;
                div.dataset.url = targetUrl;
                suggestions.appendChild(div);
            }
        });
    });

    // Affichage des résultats
    countText.textContent = `${foundCount} résultat${foundCount > 1 ? 's' : ''}`;
    countBadge.classList.remove('hidden');
    suggestions.classList.remove('hidden');

    if (foundCount === 0) {
        suggestions.innerHTML = '<div class="p-8 text-gray-400 text-center italic">Aucun guide ne semble correspondre à votre recherche...</div>';
    }
});

/**
 * NAVIGATION ENTRE VUES
 */
function showCategoryArticles(slug) {
    const category = allData.categories.find(cat => cat.slug === slug);
    if (!category) return;

    document.getElementById('categories-view').classList.add('hidden');
    document.getElementById('articles-view').classList.remove('hidden');
    document.getElementById('back-to-categories').classList.remove('hidden');
    document.getElementById('category-header').classList.remove('hidden');
    document.getElementById('selected-category-name').textContent = category.name;

    const container = document.getElementById('articles-view');
    container.innerHTML = '';
    
    category.articles.forEach(article => {
        const card = document.createElement('a');
        card.href = `article.php?category=${encodeURIComponent(category.name)}&slug=${encodeURIComponent(category.slug)}&page=${article.id}`;
        card.className = 'group block bg-white p-8 border-2 border-gray-50 rounded-3xl hover:border-blue-300 hover:shadow-2xl transition-all shadow-sm relative overflow-hidden';
        card.innerHTML = `
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-blue-50 rounded-full opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center">
                 <svg class="w-6 h-6 text-blue-500 mt-4 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <span class="inline-block px-3 py-1 bg-blue-50 text-blue-600 text-[10px] font-black rounded-lg uppercase tracking-widest mb-4">${article.cause}</span>
            <h3 class="font-black text-gray-800 text-xl group-hover:text-blue-600 transition-colors leading-tight">${article.displayTitle}</h3>
            <p class="mt-4 text-gray-400 text-sm font-medium">Consulter ce guide technique →</p>
        `;
        container.appendChild(card);
    });
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function showCategories() {
    window.history.replaceState({}, document.title, "index.php");
    document.getElementById('categories-view').classList.remove('hidden');
    document.getElementById('articles-view').classList.add('hidden');
    document.getElementById('back-to-categories').classList.add('hidden');
    document.getElementById('category-header').classList.add('hidden');
    searchInput.value = '';
    countBadge.classList.add('hidden');
    suggestions.classList.add('hidden');
}

// Fermeture des suggestions au clic extérieur
document.addEventListener('click', (e) => {
    if (!searchInput.contains(e.target) && !suggestions.contains(e.target)) {
        suggestions.classList.add("hidden");
    }
});

// Navigation au clavier
searchInput.addEventListener('keydown', (e) => {
    const items = suggestions.querySelectorAll('.suggestion-item');
    if (items.length === 0) return;

    if (e.key === 'ArrowDown') {
        e.preventDefault();
        selectedIndex = (selectedIndex + 1) % items.length;
        updateSelection(items);
    } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        selectedIndex = (selectedIndex - 1 + items.length) % items.length;
        updateSelection(items);
    } else if (e.key === 'Enter' && selectedIndex > -1) {
        window.location.href = items[selectedIndex].dataset.url;
    }
});

function updateSelection(items) {
    items.forEach((item, index) => {
        item.classList.toggle('selected', index === selectedIndex);
        if (index === selectedIndex) item.scrollIntoView({ block: 'nearest' });
    });
}
</script>
</body>
</html>