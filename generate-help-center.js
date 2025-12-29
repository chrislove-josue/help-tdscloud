const fs = require("fs");

/**
 * Génération intelligente des médias
 */
function generateMedia(categorySlug, articleId, stepIndex) {
  return {
    image: {
      url: `images/${categorySlug}/article-${articleId}-step-${stepIndex + 1}.jpg`,
      alt: `Illustration étape ${stepIndex + 1}`,
      caption: `Étape ${stepIndex + 1} – Guide visuel`
    },
    video: stepIndex === 0
      ? {
          url: `videos/${categorySlug}/article-${articleId}.mp4`,
          duration: "1:30",
          caption: "Présentation générale de la procédure"
        }
      : null
  };
}

/**
 * Génère des steps enrichis
 */
function generateSteps(rawSteps, categorySlug, articleId) {
  return rawSteps.map((step, index) => {
    const media = generateMedia(categorySlug, articleId, index);

    return {
      title: `Étape ${index + 1}`,
      text: step,
      content: {
        text: "Suivez attentivement cette instruction.",
        warning: index === 0 ? null : "Assurez-vous que l’étape précédente est terminée.",
        note: "Cette étape est standard pour les services TDS CLOUD.",
        list: index === 1
          ? ["Vérifier les informations", "Confirmer les paramètres", "Valider l’action"]
          : null
      },
      image: media.image,
      video: media.video,
      time: `${index + 2} minutes`,
      difficulty: index === 0 ? "Facile" : index === 1 ? "Facile" : "Moyen"
    };
  });
}

/**
 * JSON SOURCE
 */
const sourceData = require("./help-center.source.json");

/**
 * Transformation complète
 */
const finalData = {
  categories: sourceData.categories.map(category => ({
    id: category.id,
    name: category.name,
    slug: category.slug,
    articles: category.articles.map(article => ({
      id: article.id,
      title: article.title,
      displayTitle: article.displayTitle,
      cause: article.cause,
      steps: generateSteps(article.steps, category.slug, article.id)
    }))
  }))
};

/**
 * Écriture du fichier final
 */
fs.writeFileSync(
  "help-center.final.json",
  JSON.stringify(finalData, null, 2),
  "utf-8"
);

console.log("✅ JSON enrichi généré : images, vidéos, contenu avancé inclus");
