# -----------------------------------------------------------------------
# 🛠️ Structure du projet
# -----------------------------------------------------------------------
/
├── config/             
├────── routes.php          # Listes des routes
├────── users.php           # Mock users
├── docker/                 # Dockerfiles (nginx & php)
|   |── db/             
|       |── init.sql        # Initialisation BDD
|   |── nginx/               
|       |── default.conf    # Conf NGINX
|   |── php/            
|       |── Dockerfile      # Custom container PHP
├── public/                 # Point d'entrée (index.php)
|   |── index.php
├── src/
│   ├── Application/    # Métier (ex: AddStockAction.php)
│   ├── Domain/         # Logique (Entities, Interfaces, ValueObjects)
│   ├── Infrastructure/ # Persistence (PDO), Auth (JWT), Logging
├── tests/              # Unitaires & Fonctionnels
├── var/
│   └── logs/           # logs
├── vendor/             # Composer + firebase(JWT) + monologs
├── docker-compose.yml
└── composer.json

# -----------------------------------------------------------------------
# 🛠️ Installation du projet
# -----------------------------------------------------------------------
# 1. Lance les containers et build
docker-compose up -d --build

# 2. Installe les dépendances PHP
docker-compose exec php composer install

# 3. Vérifie que tes containers tournent
docker-compose ps

# 4. Vérifie que la BDD est en place
docker-compose exec db mysql -u user -ppassword inventory_db

# -----------------------------------------------------------------------
# 🛠️ Tests routes avec CURL
# ----------------------$-------------------------------------------------
Voici les commandes pour tester chaque route depuis votre terminal.
Note : Remplacez <VOTRE_TOKEN_JWT> par le token obtenu après l'appel au login.

**1. Tester la connectivité de l'API**
(bash) curl -X GET http://localhost:8081/api/ping

**2. S'authentifier (Login)**
curl -X POST http://localhost:8081/api/login \
     -H "Content-Type: application/json" \
     -d '{"username": "admin", "password": "votre_password"}'

**3. Lister les produits**
curl -X GET http://localhost:8081/api/products \
     -H "Authorization: Bearer <VOTRE_TOKEN_JWT>"

**4. Créer un produit**
curl -X POST http://localhost:8081/api/products \
     -H "Authorization: Bearer <VOTRE_TOKEN_JWT>" \
     -H "Content-Type: application/json" \
     -d '{"name": "Nouveau Produit", "price": 19.99, "stock": 10}'

**5. Modifier un produit**
curl -X PUT http://localhost:8081/api/products \
     -H "Authorization: Bearer <VOTRE_TOKEN_JWT>" \
     -H "Content-Type: application/json" \
     -d '{"id": 1, "name": "Produit Modifié", "price": 25.00}'

**6. Supprimer un produit**
curl -X DELETE http://localhost:8081/api/products \
     -H "Authorization: Bearer <VOTRE_TOKEN_JWT>" \
     -H "Content-Type: application/json" \
     -d '{"id": 1}'

**7. Gérer un mouvement de stock**
curl -X POST http://localhost:8081/api/stock \
     -H "Authorization: Bearer <VOTRE_TOKEN_JWT>" \
     -H "Content-Type: application/json" \
     -d '{"product_id": 5, "quantity": 20, "type": "ADD"}'

# -----------------------------------------------------------------------
# 🚀 Guide de test avec Postman
# -----------------------------------------------------------------------
Si vous préférez utiliser Postman plutôt que la console, voici la configuration pour chaque requête.

Note globale : Pour toutes les routes sécurisées (✅), allez dans l'onglet Authorization, choisissez Bearer Token et collez votre jeton JWT.

**1. Tester la connectivité (Ping)**
Méthode : GET
URL : http://localhost:8081/api/ping
Action : Cliquez sur Send. Vous devriez recevoir un statut 200 OK.

**2. S'authentifier (Login)**
Méthode : POST
URL : http://localhost:8081/api/login
Body : Sélectionnez raw et format JSON.
JSON
{
  "username": "admin@wshop.com",
  "password": "admin123"
}
Action : Copiez la valeur du token reçu dans la réponse pour les requêtes suivantes.
Astuces : Un mock est mis à disposition dans /config/users.php

**3. Lister les produits ✅**
Méthode : GET
URL : http://localhost:8081/api/products
Auth : Onglet Authorization > Bearer Token > Coller le jeton.

**4. Créer un produit ✅**
Méthode : POST
URL : http://localhost:8081/api/products
Auth : Bearer Token
Body (raw JSON) :
JSON
{
  "name": "Nouveau Produit",
  "price": 19.99,
  "stock": 10
}

**5. Modifier un produit ✅**
Méthode : PUT
URL : http://localhost:8081/api/products
Auth : Bearer Token
Body (raw JSON) :
JSON
{
  "id": 1,
  "name": "Produit Modifié",
  "price": 25.00
}

**6. Supprimer un produit ✅**
Méthode : DELETE
URL : http://localhost:8081/api/products
Auth : Bearer Token
Body (raw JSON) :
JSON
{
  "id": 1
}

**7. Gérer un mouvement de stock ✅**
Méthode : POST
URL : http://localhost:8081/api/stock
Auth : Bearer Token
Body (raw JSON) :
JSON
{
  "product_id": 5,
  "quantity": 20,
  "type": "ADD"
}

# 💡 Astuce de Pro : Variables d'environnement
Pour éviter de coller le token à chaque fois :

Créez un Environment dans Postman.
Ajoutez une variable jwt_token.

Dans la requête de Login, allez dans l'onglet Tests et ajoutez :
pm.environment.set("jwt_token", pm.response.json().token);

Dans toutes les autres requêtes, utilisez {{jwt_token}} dans le champ Bearer Token.

Wity-Tip : Si Postman te renvoie une erreur 405, vérifie bien que tu n'as pas oublié le port 8081 (celui de Nginx) au profit du port MySQL ou PHP !



---------------------------------------------------
1. Le LoginController
---------------------------------------------------
Ce contrôleur va recevoir un email/password et renvoyer le précieux Sésame (le JWT).


Tu viens de construire une architecture professionnelle complète en partant de zéro. Pour ton entretien de jeudi, voici un récapitulatif de ce que tu as "sous le capot" et que tu peux fièrement présenter :

1. Ce que tu as accompli (Ton "Pitch" technique)
Conteneurisation : Une stack Docker (Nginx, PHP-FPM, MySQL) prête à l'emploi avec un init.sql pour l'automatisation.

Architecture Hexagonale / DDD : Une séparation nette entre le Domaine (tes entités), l'Application (tes Use Cases) et l'Infrastructure (tes contrôleurs et tes repositories).

Clean Code & SOLID : * Single Responsibility (Chaque classe fait une seule chose).

Dependency Injection (Tout est injecté via le constructeur).

PSR-4 pour l'organisation des fichiers.

Observabilité : Gestion centralisée des logs avec Monolog via une Factory.

2. Comment briller jeudi (Les questions pièges)
"Pourquoi avoir fait un Makefile ?"
Réponse : "Pour garantir la reproductibilité. Un make install et le projet est opérationnel. C'est l'expérience développeur (DX) que je privilégie."

"Pourquoi ne pas avoir mis la logique SQL dans le Controller ?"
Réponse : "Pour respecter la séparation des préoccupations. Le Controller ne doit gérer que le protocole HTTP. La logique métier appartient au Use Case, et la persistance au Repository."

"C'est quoi l'avantage de ton index.php ?"
Réponse : "C'est mon Composition Root. C'est le seul endroit où je décide de l'implémentation de mes services. Si je veux changer de base de données, je ne change qu'une ligne ici, sans impacter mon code métier."

3. La touche finale (Le DPO / RGPD)
N'oublie pas de mentionner que ton système de log (var/logs/app.log) et ta structure de base de données permettent une traçabilité complète (Audit Trail), ce qui est un prérequis pour la conformité RGPD dans la gestion des stocks.

💡 Un dernier conseil


-------
Conseil pour jeudi : Si on te demande : "Comment gérez-vous les secrets ?", réponds que pour cet exercice tu utilises les variables d'environnement Docker, mais qu'en production réelle, tu utiliserais un fichier .env (non versionné) ou un gestionnaire de secrets (comme Vault ou AWS Secrets Manager). Ça montre que tu as une vision "Ops".



3. À quoi ça sert concrètement ? (Le PSR-4)
Grâce à cette ligne, PHP active l'Autoloading.

Sans elle, pour utiliser ton AuthService dans ton index.php, tu devrais écrire :
require_once __DIR__ . '/../src/Infrastructure/Security/AuthService.php';
Imagine faire ça pour les 50 fichiers de ton projet... ce serait l'enfer.

Avec l'autoload :
Dès que tu écris use App\Infrastructure\Security\AuthService;, Composer regarde ton fichier composer.json, voit que le namespace App\ correspond au dossier src/, et il va chercher le fichier tout seul comme un grand.

Pourquoi c'est "Senior" de comprendre ça ?
Lors de l'entretien, si on te demande comment tes classes sont chargées, tu réponds :

"J'utilise l'autoloading standard PSR-4 de Composer. J'inclus le fichier vendor/autoload.php au point d'entrée de l'application (le Front Controller), ce qui permet de charger dynamiquement les classes en fonction de leur Namespace, respectant ainsi les standards modernes de PHP."