// Initialiser Google Translate
function googleTranslateElementInit() {
  new google.translate.TranslateElement(
    {
      pageLanguage: 'fr',
      includedLanguages: 'fr,en,fon',
      layout: google.translate.TranslateElement.InlineLayout.SIMPLE
    },
    'google_translate_element'
  );
}

// Charger Google Translate dynamiquement
var gtScript = document.createElement('script');
gtScript.src = "//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit";
document.head.appendChild(gtScript);

// Gérer le select personnalisé
document.addEventListener('DOMContentLoaded', function() {
  const select = document.getElementById('languageSelect');

  select.addEventListener('change', function() {
    const lang = select.value;

    function tryTranslate() {
      const iframe = document.querySelector('iframe.goog-te-menu-frame');
      if (!iframe) {
        setTimeout(tryTranslate, 200); // réessayer jusqu'à ce que l'iframe soit prêt
        return;
      }

      const frameDoc = iframe.contentDocument || iframe.contentWindow.document;
      const langLink = frameDoc.querySelector(`a[lang='${lang}']`);
      if (langLink) langLink.click();
    }

    tryTranslate();
  });
});
