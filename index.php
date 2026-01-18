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
  "changer" => ["modifier", "remplacer", "editer", "permuter" , "basculer", "actualiser", "rectifier", "mise à jour", "personnaliser", "paramétrer", "update", "edit", "change", "modify" ],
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
<body class="bg-gray-50 text-black min-h-screen font-sans">

<header class="w-full sticky top-0 z-50 shadow-md">
  <div class="max-w-6xl mx-auto">
    <div class="flex flex-col bg-[#267bf1] text-white p-3 sm:flex-row justify-between items-center gap-4">
      
      <div class="w-full sm:w-auto flex justify-center sm:justify-start">
        <img 
          src="./_images/03.png" 
          class="w-32 sm:w-36 lg:w-40 brightness-0 invert" 
          alt="Logo TDS CLOUD"
          style="filter: brightness(0) invert(1);"
        >
        </div>
      
      <nav class="w-full sm:w-auto flex flex-col sm:flex-row items-center justify-center sm:justify-end gap-4 sm:gap-6">
        <div class="flex items-center gap-4 sm:gap-6">
          <a href="index.php" class="text-white font-semibold border-b-2 border-white text-sm sm:text-base">Accueil</a>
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
      </nav>
    </div>
  </div>
</header>

<main class="max-w-6xl mx-auto px-4 py-12">
        <!-- Titre principal avec espacement adaptatif -->
      <div class="mt-6 md:mt-8 lg:mt-10 text-center px-2 py-6">
        <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-gray-800 leading-tight">
          Centre d'aide TDS CLOUD
        </h1>
        <p class="text-sm sm:text-base md:text-lg text-gray-600 mt-2 md:mt-3 max-w-2xl mx-auto">
          Trouvez une solution avant de contacter le support
        </p>
      </div>
  <div class="relative max-w-3xl mx-auto mb-16">
    <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
      <svg class="h-6 w-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
    </div>
    <input id="search" type="text" autocomplete="off" placeholder="Besoin d'aide ? (ex: facture, mail, ssl...)" 
           class="w-full p-6 pl-16 pr-32 rounded-3xl border-2 border-gray-100 outline-none focus:border-blue-400 shadow-xl text-lg transition-all">
    <div id="search-count-badge" class="absolute right-5 top-1/2 -translate-y-1/2 hidden group">
        <span id="search-count" class="bg-blue-100 text-blue-600 text-xs font-black px-3 py-2 rounded-full border border-blue-200">0 résultats</span>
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
<script>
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
 * RECHERCHE
 */
searchInput.addEventListener('input', () => {
    const val = searchInput.value.toLowerCase().trim();
    suggestions.innerHTML = '';
    if (val.length < 2) { suggestions.classList.add('hidden'); countBadge.classList.add('hidden'); return; }

    let searchTerms = [val];
    for (let key in allData.synonyms) {
        if (key.includes(val) || allData.synonyms[key].some(s => s.includes(val))) {
            searchTerms.push(key); searchTerms = [...searchTerms, ...allData.synonyms[key]];
        }
    }
    const uniqueTerms = [...new Set(searchTerms)];
    let foundCount = 0;
    let seenIds = new Set();

    allData.categories.forEach(cat => {
        cat.articles.forEach(art => {
            if (seenIds.has(art.id)) return;
            const textToSearch = `${art.displayTitle} ${art.cause} ${art.keywords} ${cat.name}`.toLowerCase();
            if (uniqueTerms.some(term => textToSearch.includes(term))) {
                foundCount++; seenIds.add(art.id);
                const div = document.createElement('div');
                div.className = "p-5 hover:bg-blue-50 cursor-pointer border-b border-gray-50 bg-white suggestion-item flex justify-between items-center transition-colors";
                div.innerHTML = `<div><div class="font-bold text-gray-800">${art.displayTitle}</div><div class="text-[10px] text-gray-400 uppercase font-bold">${cat.name}</div></div><span class="text-[10px] bg-blue-100 text-[#267bf1] px-3 py-1 rounded-full font-black uppercase">${art.cause}</span>`;
                const targetUrl = `article.php?category=${encodeURIComponent(cat.name)}&slug=${encodeURIComponent(cat.slug)}&page=${art.id}`;
                div.onclick = () => window.location.href = targetUrl;
                suggestions.appendChild(div);
            }
        });
    });
    countText.textContent = `${foundCount} résultat${foundCount > 1 ? 's' : ''}`;
    countBadge.classList.remove('hidden');
    suggestions.classList.toggle('hidden', false);
    if (foundCount === 0) suggestions.innerHTML = '<div class="p-8 text-gray-400 text-center italic">Aucun résultat...</div>';
});

/**
 * NAVIGATION ENTRE VUES
 */
function showCategoryArticles(slug) {
    const category = allData.categories.find(cat => cat.slug === slug);
    if (!category) return;

    // --- INTELLIGENCE : REDIRECTION DIRECTE SI 1 SEUL ARTICLE ---
    if (category.articles.length === 1) {
        const art = category.articles[0];
        const targetUrl = `article.php?category=${encodeURIComponent(category.name)}&slug=${encodeURIComponent(category.slug)}&page=${art.id}`;
        window.location.href = targetUrl;
        return; // On arrête l'exécution ici
    }
    // -----------------------------------------------------------

    // Sinon, on affiche la liste normalement
    const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?show_cat=' + slug;
    window.history.pushState({ path: newUrl }, '', newUrl);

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
        card.className = 'group block bg-white p-8 border-2 border-gray-50 rounded-3xl hover:border-blue-300 hover:shadow-xl transition-all shadow-sm relative overflow-hidden';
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
    window.history.pushState({}, document.title, "index.php");
    document.getElementById('categories-view').classList.remove('hidden');
    document.getElementById('articles-view').classList.add('hidden');
    document.getElementById('back-to-categories').classList.add('hidden');
    document.getElementById('category-header').classList.add('hidden');
}

// INITIALISATION AU CHARGEMENT (Pour gérer index.php?show_cat=...)
window.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    const catToShow = params.get('show_cat');
    if (catToShow) showCategoryArticles(catToShow);
});

document.addEventListener('click', (e) => {
    if (!searchInput.contains(e.target) && !suggestions.contains(e.target)) suggestions.classList.add("hidden");
});
</script>
</body>
</html>