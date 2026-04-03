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
│   ├── Domain/         # Logique (Entities, Interfaces)
│   ├── Infrastructure/ # Persistence (PDO), Database, Auth (JWT), Filtre, Logging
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
     -d '{"name": "Nouveau Produit", "sku": "test", "quantity": 10}'

**5. Modifier un produit**
curl -X PUT http://localhost:8081/api/products \
     -H "Authorization: Bearer <VOTRE_TOKEN_JWT>" \
     -H "Content-Type: application/json" \
     -d '{"id": 1, "name": "Produit Modifié", "sku": "test", "quantity": 10}'

**6. Supprimer un produit**
curl -X DELETE http://localhost:8081/api/products \
     -H "Authorization: Bearer <VOTRE_TOKEN_JWT>" \
     -H "Content-Type: application/json" \
     -d '{"id": 1}'

**7. Gérer un mouvement de stock**
curl -X POST http://localhost:8081/api/stock \
     -H "Authorization: Bearer <VOTRE_TOKEN_JWT>" \
     -H "Content-Type: application/json" \
     -d '{"sku": "IPHONE-17", "quantity": -1}'

# -----------------------------------------------------------------------
# 🚀 Guide de test avec Postman
# -----------------------------------------------------------------------
Si vous préférez utiliser Postman plutôt que la console, voici la configuration pour chaque requête.

Note globale : Pour toutes les routes sécurisées (✅), allez dans l'onglet Authorization, choisissez Bearer Token et collez votre jeton JWT.
$
**1. Tester la connectivité (Ping)**
Méthode : GET
URL : http://localhost:8081/api/ping
Action : Cliquez sur Send. Vous devriez recevoir un statut 200 OK.

**2. S'authentifier (Login)**
Méthode : POST
URL : http://localhost:8081/api/login
Body : Sélectionnez raw et format JSON.
JSON RAW
{
  "username": "admin@wshop.com",
  "password": "admin123"
}
Action : Copiez la valeur du token reçu dans la réponse pour les requêtes suivantes.
Astuces : Un mock est mis à disposition dans /config/users.php

**3. Lister les produits ✅**
Méthode : GET
URL : http://localhost:8081/api/products
Auth : Bearer Token

**4. Detail produit ✅**
Méthode : GET
URL : http://localhost:8081/api/products
Auth : Bearer Token
Params: id: int

**4. Créer un produit ✅**
Méthode : POST
URL : http://localhost:8081/api/products
Auth : Bearer Token
Body (raw JSON) :
JSON
{
  "name": "Nouveau Produit",
  "sku": "new prod",
  "quantity": 10
}

**5. Modifier un produit (seul une donnée peut etre modifié) ✅**
Méthode : PUT
URL : http://localhost:8081/api/products
Auth : Bearer Token
Body (raw JSON) :
JSON
{
  "id": 1,
  "name": "Produit Modifié",
  "sku": toto,
  "quantity": 10000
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

**7. Gérer un mouvement de stock (positif: add stock, si negatif: remove stock) ✅**
Méthode : POST
URL : http://localhost:8081/api/stock
Auth : Bearer Token
Body (raw JSON) :
JSON
{
  "sku": 5,
  "quantity": 20,
}

# -----------------------------------------------------------------------
# 🚀 Tests fonctionnels
# -----------------------------------------------------------------------
docker-compose exec php ./vendor/bin/phpunit tests/Unit/ProductTest.php

# -----------------------------------------------------------------------
# 🚀 RESUME
# -----------------------------------------------------------------------
- Conteneurisation : Une stack Docker (Nginx, PHP-FPM, MySQL) prête à l'emploi avec un init.sql pour l'initialisation de la bdd.
- Architecture Hexagonale / DDD : Une séparation nette entre le Domaine (tes entités), l'Application (tes Use Cases) et l'Infrastructure (tes contrôleurs et tes repositories).
- Clean Code & SOLID : * Single Responsibility (Chaque classe fait une seule chose).
- Dependency Injection (Tout est injecté via le constructeur).
- PSR-4 pour l'organisation des fichiers.
- Observabilité : Gestion centralisée des logs avec Monolog via une Factory.