import requests
from bs4 import BeautifulSoup

url = "https://docs.plesk.com/fr-FR/obsidian/customer-guide/d%C3%A9marrer-rapidement-avec-plesk.69259/"

# Récupérer la page
headers = {
    "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36"
}
response = requests.get(url, headers=headers)

if response.status_code == 200:
    soup = BeautifulSoup(response.text, "html.parser")
    
    # Chercher le contenu principal (à adapter selon la page)
    main_content = soup.find("div", class_="doc-content")  # vérifier la classe exacte
    
    if main_content:
        # Supprimer les scripts et styles
        for tag in main_content(["script", "style"]):
            tag.decompose()
        
        # Afficher le texte nettoyé
        print(main_content.get_text(separator="\n", strip=True))
    else:
        print("Le contenu principal n'a pas été trouvé. Probablement chargé via JavaScript.")
else:
    print("Erreur lors de la requête:", response.status_code)
