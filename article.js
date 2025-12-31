      // Variables globales
      let currentCategory = null;
      let currentArticle = null;
      let categoryArticles = [];

      // Charger les données depuis data.json
      fetch("data.json")
        .then((response) => {
          if (!response.ok) {
            throw new Error(`Erreur HTTP: ${response.status}`);
          }
          return response.json();
        })
        .then((data) => {
          // Récupération des paramètres depuis l'URL
          const params = new URLSearchParams(window.location.search);
          const categorySlug = params.get("cat");
          const articleId = parseInt(params.get("id"));

          if (!categorySlug || !articleId) {
            showError(
              "Paramètres manquants",
              "L'URL doit contenir les paramètres 'cat' et 'id'"
            );
            return;
          }

          // Trouver la catégorie par son slug
          const category = data.categories.find(
            (cat) => cat.slug === categorySlug
          );

          if (!category) {
            showError(
              "Catégorie introuvable",
              `La catégorie "${categorySlug}" n'existe pas.`
            );
            return;
          }

          // Trouver l'article dans la catégorie
          const article = category.articles.find((art) => art.id === articleId);

          if (!article) {
            showError(
              "Article introuvable",
              `L'article avec l'ID ${articleId} n'existe pas dans la catégorie ${category.name}.`
            );
            return;
          }

          // Stocker les données pour la navigation
          currentCategory = category;
          currentArticle = article;
          categoryArticles = category.articles;

          // Afficher l'article
          displayArticle(article, category);

          // Configurer la navigation
          setupNavigation(articleId);
        })
        .catch((error) => {
          console.error("Erreur de chargement des données:", error);
          showError(
            "Erreur technique",
            "Impossible de charger les données. Veuillez réessayer."
          );
        });

      // Fonction pour afficher du contenu enrichi
      function renderEnrichedContent(content) {
        if (!content) return "";

        // Si c'est une chaîne simple, la retourner telle quelle
        if (typeof content === "string") {
          return `<div class="step-content text-gray-700 leading-relaxed">${content}</div>`;
        }

        // Si c'est un objet avec différentes propriétés
        let html = '<div class="step-content space-y-4">';

        if (content.text) {
          html += `<p class="text-gray-700 leading-relaxed">${content.text}</p>`;
        }

        if (content.image) {
          html += `
            <div class="my-4">
              <img src="${content.image.url || content.image}" 
                   alt="${content.image.alt || "Illustration"}" 
                   class="rounded-lg w-72 h-72 mx-auto shadow-lg"
                   loading="lazy">
              ${content.image.caption
                ? `<p class="text-sm text-gray-600 text-center mt-3 italic">${content.image.caption}</p>`
                : ""}
            </div>
          `;
        }

        if (content.video) {
          html += `
            <div class="my-4">
              <video controls 
                     class="rounded-lg w-full h-auto mx-auto shadow-lg"
                     ${content.video.poster ? `poster="${content.video.poster}"` : ""}>
                <source src="${content.video.url || content.video}" type="video/mp4">
                Votre navigateur ne supporte pas la lecture de vidéos.
              </video>
              ${content.video.caption
                ? `<p class="text-sm text-gray-600 text-center mt-3 italic">${content.video.caption}</p>`
                : ""}
            </div>
          `;
        }

        if (content.code) {
          html += `
            <div class="my-4">
              <div class="flex items-center justify-between bg-gray-900 text-gray-300 px-4 py-2 rounded-t-lg">
                <span class="text-sm font-mono">Code</span>
                <button onclick="copyCode(this)" class="text-xs hover:text-white flex items-center">
                  <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                  </svg>
                  Copier
                </button>
              </div>
              <pre class="rounded-b-lg overflow-x-auto"><code>${content.code}</code></pre>
              ${content.codeCaption
                ? `<p class="text-sm text-gray-600 mt-2">${content.codeCaption}</p>`
                : ""}
            </div>
          `;
        }

        if (content.list && Array.isArray(content.list)) {
          html += `
            <div class="my-4">
              <ul class="list-disc pl-5 space-y-2">
                ${content.list.map((item) => `<li class="text-gray-700">${item}</li>`).join("")}
              </ul>
            </div>
          `;
        }

        if (content.table && Array.isArray(content.table)) {
          html += `
            <div class="my-4 overflow-x-auto">
              <table class="min-w-full">
                <thead>
                  <tr class="bg-gray-50">
                    ${content.table[0]
                      .map(
                        (cell) =>
                          `<th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border">${cell}</th>`
                      )
                      .join("")}
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                  ${content.table
                    .slice(1)
                    .map(
                      (row) =>
                        `<tr class="hover:bg-gray-50">${row
                          .map((cell) => `<td class="px-4 py-3 text-sm text-gray-600 border">${cell}</td>`)
                          .join("")}</tr>`
                    )
                    .join("")}
                </tbody>
              </table>
            </div>
          `;
        }

        if (content.warning) {
          html += `
            <div class="my-4 p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded-r-lg">
              <div class="flex">
                <div class="flex-shrink-0">
                  <svg class="h-5 w-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.73 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                  </svg>
                </div>
                <div class="ml-3">
                  <p class="text-sm text-yellow-700 font-medium">Attention</p>
                  <p class="text-sm text-yellow-600 mt-1">${content.warning}</p>
                </div>
              </div>
            </div>
          `;
        }

        if (content.note) {
          html += `
            <div class="my-4 p-4 bg-blue-50 border-l-4 border-blue-500 rounded-r-lg">
              <div class="flex">
                <div class="flex-shrink-0">
                  <svg class="h-5 w-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
                <div class="ml-3">
                  <p class="text-sm text-blue-700 font-medium">Note</p>
                  <p class="text-sm text-blue-600 mt-1">${content.note}</p>
                </div>
              </div>
            </div>
          `;
        }

        html += "</div>";
        return html;
      }

      // Fonction pour copier du code
      function copyCode(button) {
        const codeElement = button.closest('.my-4').querySelector('code');
        const codeText = codeElement.textContent;
        navigator.clipboard.writeText(codeText).then(() => {
          const originalText = button.textContent;
          button.innerHTML = 'Copié !';
          button.classList.add('text-green-500');
          setTimeout(() => {
            button.innerHTML = originalText;
            button.classList.remove('text-green-500');
          }, 2000);
        });
      }

      function displayArticle(article, category) {
        // Mettre à jour le titre
        document.getElementById("article-title").textContent = article.displayTitle;
        document.title = article.displayTitle + " – TDS CLOUD";

        // Mettre à jour la cause
        document.getElementById("cause-text").textContent = article.cause;

        // Mettre à jour la catégorie
        document.getElementById("current-category-name").textContent = category.name;

        // Mettre à jour l'ID de l'article
        const articleIdFormatted = `ART-${article.id.toString().padStart(3, "0")}`;
        document.getElementById("article-id").textContent = articleIdFormatted;
        document.getElementById("article-id-large").textContent = articleIdFormatted;

        // Configurer le lien de retour à la catégorie
       const backLink = document.getElementById("back-to-category");
backLink.href = `category.html?cat=${category.slug}`;
document.getElementById("category-link-text").textContent = category.name;


// ★ Temps & difficulté au niveau ARTICLE
document.getElementById("article-time").textContent =
  article.time || "Non spécifié";

document.getElementById("article-difficulty").textContent =
  article.difficulty || "Non spécifiée";

  
        // Configurer le lien de contact avec les paramètres
        const contactLink = document.getElementById("contact-support-link");
        const articleParams = new URLSearchParams({
          cat: category.slug,
          id: article.id,
          title: encodeURIComponent(article.displayTitle),
          categoryName: encodeURIComponent(category.name),
        });
        contactLink.href = `choix-canal.html?${articleParams.toString()}`;

        // Ajouter les étapes
        const stepsEl = document.getElementById("article-steps");
        stepsEl.innerHTML = "";

        if (article.steps && article.steps.length > 0) {
          article.steps.forEach((step, index) => {
            const stepDiv = document.createElement("div");
            stepDiv.className = "step-card bg-white border border-gray-200 rounded-xl p-5 sm:p-6 fade-in-up";
            stepDiv.style.animationDelay = `${index * 0.1}s`;

            // En-tête de l'étape avec le texte principal
            const stepHeader = document.createElement("div");
            stepHeader.className = "flex items-start mb-4";

            // Vérifier si c'est un objet avec propriété 'text' ou une chaîne simple
            const stepText = typeof step === "string" ? step : step.text || "";

            stepHeader.innerHTML = `
              <span class="inline-flex items-center justify-center w-8 h-8 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-full text-sm font-bold mr-4 flex-shrink-0 shadow">
                ${index + 1}
              </span>
              <div class="flex-1">
                <h3 class="font-bold text-lg text-gray-800 mb-2">${stepText}</h3>
              </div>
            `;

            // Contenu de l'étape
            const stepContent = document.createElement("div");
            stepContent.className = "ml-12 mt-2";

            // Si c'est un objet avec du contenu enrichi
            if (typeof step === "object" && step.content) {
              stepContent.innerHTML = renderEnrichedContent(step.content);
            } else if (typeof step === "object" && step.details) {
              // Compatibilité avec d'autres formats
              stepContent.innerHTML = renderEnrichedContent(step.details);
            }

            // Footer de l'étape (temps estimé, difficulté, etc.)
            let stepFooter = "";
            if (step.time) {
              stepFooter += `
                <div class="flex items-center mt-4 text-sm text-gray-600 bg-gray-50 p-3 rounded-lg">
                  <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  <span class="font-medium">Temps estimé :</span>
                  <span class="ml-2">${step.time}</span>
                </div>
              `;
            }

            if (step.difficulty) {
              stepFooter += `
                <div class="flex items-center mt-2 text-sm text-gray-600">
                  <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                  </svg>
                  <span class="font-medium">Difficulté :</span>
                  <span class="ml-2">${step.difficulty}</span>
                </div>
              `;
            }

            stepDiv.appendChild(stepHeader);

            // Ajouter le contenu seulement s'il y en a
            if (stepContent.innerHTML.trim() !== "") {
              stepDiv.appendChild(stepContent);
            }

            if (stepFooter) {
              const footerDiv = document.createElement("div");
              footerDiv.className = "mt-4 pt-4 border-t border-gray-200 ml-12";
              footerDiv.innerHTML = stepFooter;
              stepDiv.appendChild(footerDiv);
            }

            stepsEl.appendChild(stepDiv);
          });
        } else {
          stepsEl.innerHTML = `
            <div class="text-center py-8 sm:py-12">
              <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
              <p class="mt-4 text-gray-500 text-lg">Aucune procédure disponible pour cet article.</p>
            </div>
          `;
        }
      }

      function setupNavigation(currentArticleId) {
        // Trouver l'index de l'article actuel
        const currentIndex = categoryArticles.findIndex(
          (art) => art.id === currentArticleId
        );

        // Afficher la navigation si on a au moins 2 articles
        if (categoryArticles.length > 1) {
          document.getElementById("article-navigation").classList.remove("hidden");
          document.getElementById("article-navigation-mobile").classList.remove("hidden");

          // Configuration de l'article précédent
          if (currentIndex > 0) {
            const prevArticle = categoryArticles[currentIndex - 1];
            document.getElementById("prev-article").href = 
            document.getElementById("prev-article-mobile").href = 
              `article.html?cat=${currentCategory.slug}&id=${prevArticle.id}`;
            document.getElementById("prev-article-title").textContent = 
              prevArticle.displayTitle.substring(0, 50) + 
              (prevArticle.displayTitle.length > 50 ? "..." : "");
          } else {
            document.getElementById("prev-article").style.display = 'none';
            document.getElementById("prev-article-mobile").style.display = 'none';
          }

          // Configuration de l'article suivant
          if (currentIndex < categoryArticles.length - 1) {
            const nextArticle = categoryArticles[currentIndex + 1];
            document.getElementById("next-article").href = 
            document.getElementById("next-article-mobile").href = 
              `article.html?cat=${currentCategory.slug}&id=${nextArticle.id}`;
            document.getElementById("next-article-title").textContent = 
              nextArticle.displayTitle.substring(0, 50) + 
              (nextArticle.displayTitle.length > 50 ? "..." : "");
          } else {
            document.getElementById("next-article").style.display = 'none';
            document.getElementById("next-article-mobile").style.display = 'none';
          }
        }
      }

      function showError(title, message) {
        document.getElementById("article-title").textContent = title;
        document.getElementById("cause-text").textContent = message;
        document.getElementById("category-badge").classList.add("hidden");

        const stepsEl = document.getElementById("article-steps");
        stepsEl.innerHTML = `
          <div class="p-4 sm:p-6 bg-gradient-to-r from-red-50 to-red-100 rounded-xl border border-red-200 fade-in-up">
            <div class="flex items-start">
              <svg class="w-6 h-6 text-red-500 mr-4 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <div>
                <h3 class="font-bold text-red-800 text-lg mb-2">${title}</h3>
                <p class="text-red-700 mb-6">${message}</p>
                <div class="space-y-3">
                  <a href="index.html" 
                     class="flex items-center text-blue-600 hover:text-blue-800 bg-white p-3 rounded-lg border border-gray-200 transition-colors duration-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Retour à l'accueil
                  </a>
                  <a href="category.html" 
                     class="flex items-center text-blue-600 hover:text-blue-800 bg-white p-3 rounded-lg border border-gray-200 transition-colors duration-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    Parcourir toutes les catégories
                  </a>
                </div>
              </div>
            </div>
          </div>
        `;

        // Cacher la navigation entre articles en cas d'erreur
        document.getElementById("article-navigation").classList.add("hidden");
        document.getElementById("article-navigation-mobile").classList.add("hidden");
      }

      // Gestion des raccourcis clavier
      document.addEventListener('keydown', (e) => {
        // Navigation avec les flèches gauche/droite
        if (e.key === 'ArrowLeft') {
          const prevLink = document.getElementById('prev-article');
          if (prevLink && prevLink.style.display !== 'none') {
            window.location.href = prevLink.href;
          }
        } else if (e.key === 'ArrowRight') {
          const nextLink = document.getElementById('next-article');
          if (nextLink && nextLink.style.display !== 'none') {
            window.location.href = nextLink.href;
          }
        }
      });
