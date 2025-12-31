const fs = require("fs");

/**
 * Génération des médias
 */
function generateMedia(stepIndex) {
  return {
    image: {
      url: "images/illustration.png",
      alt: `Illustration étape ${stepIndex + 1}`,
      caption: `Étape ${stepIndex + 1} – Guide visuel`
    }
  };
}

/**
 * Génère des valeurs time et difficulty par défaut basées sur l'ID ou le titre
 */
function generateDefaultMetadata(article) {
  // Logique simple pour générer des valeurs par défaut
  const difficulties = ["Facile", "Moyen", "Difficile"];
  const times = ["5 minutes", "10 minutes", "15 minutes", "30 minutes", "1 heure"];
  
  // Utiliser l'ID de l'article pour déterminer les valeurs (modulo pour éviter les dépassements)
  const difficultyIndex = article.id % difficulties.length;
  const timeIndex = article.id % times.length;
  
  return {
    time: times[timeIndex],
    difficulty: difficulties[difficultyIndex]
  };
}

/**
 * Génération des étapes
 */
function generateSteps(rawSteps) {
  return rawSteps.map((step, index) => {
    const media = generateMedia(index);

    return {
      text: step,
      content: {
        text: "Suivez attentivement cette instruction.",
        warning: index === 0 ? null : "Assurez-vous que l'étape précédente est terminée.",
        note: "Cette étape est standard pour les services TDS CLOUD.",
        list:
          index === 1
            ? [
                "Vérifier les informations",
                "Confirmer les paramètres",
                "Valider l'action"
              ]
            : null,
        image: media.image
      }
    };
  });
}

/**
 * Source
 */
const sourceData = require("./help-center.source.json");

/**
 * Transformation finale avec valeurs par défaut
 */
const finalData = {
  categories: sourceData.categories.map(category => ({
    id: category.id,
    name: category.name,
    slug: category.slug,
    articles: category.articles.map(article => {
      // Générer les métadonnées par défaut si non présentes
      const defaultMetadata = generateDefaultMetadata(article);
      
      return {
        id: article.id,
        title: article.title,
        displayTitle: article.displayTitle,

        // ⬇️ Utiliser les valeurs du source ou les valeurs par défaut
        time: article.time || defaultMetadata.time,
        difficulty: article.difficulty || defaultMetadata.difficulty,

        cause: article.cause,
        steps: generateSteps(article.steps)
      };
    })
  }))
};

/**
 * Écriture
 */
fs.writeFileSync(
  "data.json",
  JSON.stringify(finalData, null, 2),
  "utf-8"
);

console.log("✅ JSON généré avec time & difficulty (valeurs par défaut si manquantes)");