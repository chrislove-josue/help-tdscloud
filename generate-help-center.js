const fs = require("fs");

/**
 * Génération des médias (chemins simples)
 */
function generateMedia(stepIndex) {
  return {
    image: {
      url: "images/illustration.png",
      alt: `Illustration étape ${stepIndex + 1}`,
      caption: `Étape ${stepIndex + 1} – Guide visuel`
    },
    video: stepIndex === 0
      ? {
          url: "videos/presentation.mp4",
          duration: "1:30",
          caption: "Présentation générale de la procédure"
        }
      : null
  };
}

/**
 * Génère des steps enrichis
 */
function generateSteps(rawSteps) {
  return rawSteps.map((step, index) => {
    const media = generateMedia(index);

    // Création du contenu enrichi
    const content = {
      text: "Suivez attentivement cette instruction.",
      warning: index === 0
        ? null
        : "Assurez-vous que l’étape précédente est terminée.",
      note: "Cette étape est standard pour les services TDS CLOUD.",
      list: index === 1
        ? [
            "Vérifier les informations",
            "Confirmer les paramètres",
            "Valider l'action"
          ]
        : null
    };

    // Ajouter les médias seulement s'ils existent
    if (media.image) {
      content.image = media.image;
    }
    if (media.video) {
      content.video = media.video;
    }

    return {
      text: step, // le texte de l'étape (sans le numéro)
      content: content,
      time: `${index + 2} minutes`,
      difficulty:
        index === 0 ? "Facile" :
        index === 1 ? "Facile" :
        "Moyen"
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
      steps: generateSteps(article.steps)
    }))
  }))
};

/**
 * Écriture du fichier final
 */
fs.writeFileSync(
  "data.json",
  JSON.stringify(finalData, null, 2),
  "utf-8"
);

console.log("✅ JSON généré avec chemins simples : images/ et videos/");