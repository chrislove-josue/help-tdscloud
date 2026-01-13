const fs = require("fs");

/**
 * Génération des médias personnalisés selon l'article
 */
function generateMedia(stepIndex, articleTitle) {
  const articleSlug = articleTitle.toLowerCase().replace(/[^a-z0-9]+/g, '-');
  
  return {
    image: {
      url: `_images/${articleSlug}-step-${stepIndex + 1}.png`,
      alt: `${articleTitle} - Étape ${stepIndex + 1}`,
      caption: `Étape ${stepIndex + 1}`
    }
  };
}

/**
 * Génère des valeurs time et difficulty intelligentes
 */
function generateDefaultMetadata(article) {
  const difficulties = ["Facile", "Moyen", "Difficile"];
  const times = ["2 minutes", "5 minutes", "10 minutes", "15 minutes", "30 minutes", "1 heure"];
  
  let difficultyIndex = 0;
  let timeIndex = 2; // Par défaut 10 minutes
  
  // Logique spécifique pour le guide démarrage
  if (article.id >= 70 && article.id <= 74) {
    switch(article.id) {
      case 70: // Guide complet
        timeIndex = 1; // 5 minutes
        difficultyIndex = 0; // Facile
        break;
      case 71: // Accès Plesk
        timeIndex = 0; // 2 minutes
        difficultyIndex = 0; // Facile
        break;
      case 72: // Création email
        timeIndex = 1; // 5 minutes
        difficultyIndex = 0; // Facile
        break;
      case 73: // Configuration Outlook
        timeIndex = 2; // 10 minutes
        difficultyIndex = 1; // Moyen
        break;
      case 74: // Roundcube
        timeIndex = 0; // 2 minutes
        difficultyIndex = 0; // Facile
        break;
    }
  } else {
    // Logique pour les autres articles
    const lowerTitle = article.title.toLowerCase();
    const lowerCause = article.cause.toLowerCase();
    
    if (lowerTitle.includes("configurer") || 
        lowerTitle.includes("migration") ||
        lowerTitle.includes("sécuriser") ||
        lowerCause.includes("erreur") ||
        lowerCause.includes("problème technique")) {
      difficultyIndex = 1; // Moyen
    }
    
    if (lowerTitle.includes("débogage") ||
        lowerTitle.includes("avancé") ||
        lowerCause.includes("attaque") ||
        lowerCause.includes("piratage")) {
      difficultyIndex = 2; // Difficile
    }
    
    timeIndex = Math.min(Math.floor(article.steps.length / 2), times.length - 1);
  }
  
  return {
    time: article.time || times[timeIndex],
    difficulty: article.difficulty || difficulties[difficultyIndex]
  };
}

/**
 * Génération des étapes avec contenu personnalisé
 */
function generateSteps(rawSteps, articleId, articleTitle) {
  return rawSteps.map((step, index) => {
    const media = generateMedia(index, articleTitle);
    
    let note = "Suivez cette étape attentivement.";
    let warning = null;
    let list = null;
    
    // Logique enrichie pour le guide démarrage
    if (articleId >= 70 && articleId <= 74) {
      switch(articleId) {
        case 70: // Guide complet
          if (index === 0) {
            note = "Ce guide couvre les 3 fonctionnalités principales de TDS CLOUD";
            list = [
              "Accès au panneau Plesk",
              "Création d'adresses email",
              "Configuration d'Outlook"
            ];
          }
          break;
          
        case 71: // Accès Plesk
          if (index === 1) {
            note = "URL spécifique TDS CLOUD : https://hosting1.tdshosting.bj:8443";
            warning = "Toujours utiliser https:// pour une connexion sécurisée";
          }
          if (index === 2) {
            note = "Les identifiants sont envoyés par email après votre souscription";
            list = [
              "Nom d'utilisateur : fourni par TDS",
              "Mot de passe : fourni par TDS",
              "Conservez ces identifiants en lieu sûr"
            ];
          }
          break;
          
        case 72: // Création email
          if (index === 0) {
            note = "Plesk est le panneau d'administration de votre hébergement TDS";
          }
          if (index === 2) {
            note = "Choisissez un mot de passe sécurisé pour votre email professionnel";
            list = [
              "Minimum 8 caractères",
              "Lettres majuscules et minuscules",
              "Chiffres et caractères spéciaux"
            ];
          }
          if (index === 4) {
            note = "Roundcube est le webmail intégré à TDS CLOUD";
            warning = "Utilisez l'adresse email complète (nom@domaine.bj)";
          }
          break;
          
        case 73: // Configuration Outlook
          if (index === 2) {
            note = "IMAP permet de synchroniser vos emails sur plusieurs appareils";
          }
          if (index === 3) {
            note = "Paramètres IMAP TDS CLOUD :";
            warning = "SSL/TLS est obligatoire pour la sécurité";
            list = [
              "Serveur : mail.votredomaine.bj",
              "Port : 993",
              "Chiffrement : SSL/TLS"
            ];
          }
          if (index === 4) {
            note = "Paramètres SMTP TDS CLOUD :";
            list = [
              "Serveur : mail.votredomaine.bj",
              "Port : 465",
              "Chiffrement : SSL/TLS"
            ];
          }
          break;
          
        case 74: // Roundcube
          if (index === 0) {
            note = "Accès direct depuis Plesk sans configuration supplémentaire";
          }
          if (index === 1) {
            note = "Mêmes identifiants que pour Plesk et Outlook";
          }
          break;
      }
    }
    
    // Logique pour l'article 12 (Plesk dans Hébergement)
    if (articleId === 12) {
      if (index === 1) {
        note = "Interface d'administration principale de votre hébergement";
        warning = "Conservez vos identifiants de connexion";
      }
    }
    
    return {
      text: step,
      content: {
        text: step,
        warning: warning,
        note: note,
        list: list,
        image: media.image
      }
    };
  });
}

/**
 * Génère des articles similaires
 */
function generateRelatedArticles(currentId, articles, categoryId) {
  const currentArticle = articles.find(a => a.id === currentId);
  if (!currentArticle) return [];
  
  // Pour le guide démarrage, liens vers les autres articles du guide
  if (categoryId === 0) {
    return articles
      .filter(a => a.id !== currentId && a.id >= 70 && a.id <= 74)
      .slice(0, 3)
      .map(a => ({
        id: a.id,
        title: a.displayTitle,
        slug: a.title.toLowerCase().replace(/[^a-z0-9]+/g, '-')
      }));
  }
  
  // Pour les autres catégories
  return articles
    .filter(a => a.id !== currentId)
    .slice(0, 3)
    .map(a => ({
      id: a.id,
      title: a.displayTitle,
      slug: a.title.toLowerCase().replace(/[^a-z0-9]+/g, '-')
    }));
}

/**
 * Source
 */
const sourceData = require("./help-center.source.json");

/**
 * Transformation finale avec améliorations
 */
const finalData = {
  categories: sourceData.categories.map(category => ({
    id: category.id,
    name: category.name,
    slug: category.slug,
    description: category.description || `Guide d'assistance pour ${category.name} TDS CLOUD`,
    articles: category.articles.map(article => {
      // Générer les métadonnées par défaut
      const defaultMetadata = generateDefaultMetadata(article);
      
      return {
        id: article.id,
        title: article.title,
        displayTitle: article.displayTitle,
        time: article.time || defaultMetadata.time,
        difficulty: article.difficulty || defaultMetadata.difficulty,
        cause: article.cause,
        introduction: article.introduction || null,
        lastUpdated: new Date().toISOString().split('T')[0],
        steps: generateSteps(article.steps, article.id, article.title),
        relatedArticles: generateRelatedArticles(article.id, category.articles, category.id),
        tags: generateTags(article, category.id)
      };
    })
  }))
};

/**
 * Génère des tags pertinents
 */
function generateTags(article, categoryId) {
  const tags = ["TDS CLOUD"];
  
  if (categoryId === 0) {
    tags.push("Guide Démarrage", "Nouveau Client");
    
    if (article.id === 71) tags.push("Plesk", "Connexion", "Hébergement");
    if (article.id === 72) tags.push("Email", "Roundcube", "Webmail");
    if (article.id === 73) tags.push("Outlook", "Configuration", "IMAP", "SMTP");
    if (article.id === 74) tags.push("Roundcube", "Webmail", "Email en ligne");
  }
  
  if (article.title.includes("SSL") || article.title.includes("HTTPS")) {
    tags.push("Sécurité", "Certificat SSL");
  }
  
  if (article.title.includes("email") || article.title.includes("mail")) {
    tags.push("Messagerie", "Email professionnel");
  }
  
  return tags;
}

/**
 * Écriture
 */
fs.writeFileSync(
  "help-center.final.json",
  JSON.stringify(finalData, null, 2),
  "utf-8"
);

console.log("✅ Centre d'aide généré avec succès !");
console.log(`📊 Statistiques :`);
console.log(`   - Catégories : ${finalData.categories.length}`);
console.log(`   - Articles totaux : ${finalData.categories.reduce((sum, cat) => sum + cat.articles.length, 0)}`);
console.log(`   - Articles guide démarrage : ${finalData.categories.find(c => c.id === 0)?.articles.length || 0}`);
console.log(`   - Fichier généré : help-center.final.json`);
console.log(`\n📋 Guide Démarrage TDS CLOUD intégré :`);
console.log(`   • Article 70 : Guide complet d'introduction`);
console.log(`   • Article 71 : Accès au panneau Plesk`);
console.log(`   • Article 72 : Création d'adresses email`);
console.log(`   • Article 73 : Configuration Outlook`);
console.log(`   • Article 74 : Utilisation de Roundcube Webmail`);