# Auction Calculator

Symfony API + Vue 3 Frontend (JWT, PostgreSQL, Docker)

Application complète permettant de calculer des frais d’enchères pour des véhicules (ordinaires ou de luxe), de sauvegarder les devis en base de données et de les consulter via une interface web moderne.

---

## Stack technique

### Backend

- PHP 8.3+
- Symfony 7.x
- Doctrine ORM + Migrations
- PostgreSQL
- Authentification JWT (LexikJWTAuthenticationBundle)
- CORS (NelmioCorsBundle)
- Tests unitaires & fonctionnels (PHPUnit)

### Frontend
- Vue 3
- Vite
- Tailwind CSS
- Auth JWT (stockage via `authStore`)
- Event bus (refresh quotes)

---

## Ports utilisés (par défaut)

| Service    | URL |
|-----------|-----|
| Frontend  | http://localhost:5173 |
| Backend API (nginx) | http://localhost:8080 |
| PostgreSQL | interne Docker |

---

## Compte de démonstration

Un utilisateur de démonstration est disponible après l’initialisation :

- **Email** : `demo@example.com`
- **Mot de passe** : `password`

---

### Endpoints principaux

| Méthode | Endpoint | Description |
|------|--------|------------|
| POST | `/api/auth/login` | Authentification (JWT) |
| GET | `/api/vehicle-types` | Types de véhicules |
| POST | `/api/quotes` | Créer un devis |
| GET | `/api/quotes` | Lister les devis |
| GET | `/api/quotes/{id}` | Détail d’un devis |

---

### Documentation du api et test avec swagger

http://localhost:8080/api/doc

# Démarrage avec Docker (RECOMMANDÉ)

Docker est la méthode recommandée afin d’éviter les conflits de versions locales.

---

## Prérequis

- Docker Desktop
- Docker Compose v2 (`docker compose`)

---

## Lancer le projet pour la première fois

Depuis la racine du projet :

```bash
docker compose up -d --build
```


## Initialisation du backend (OBLIGATOIRE au premier lancement)

### Installer les dépendances PHP

docker compose exec backend composer install

### Générer les clés JWT (dev)

docker compose exec backend sh -lc 'mkdir -p config/jwt \
 && openssl genrsa -out config/jwt/private.pem 4096 \
 && openssl rsa -pubout -in config/jwt/private.pem -out config/jwt/public.pem'


### Créer la base et appliquer les migrations

docker compose exec backend php bin/console doctrine:migrations:migrate -n

### Charger les données de démo (fixtures)

docker compose exec backend php bin/console doctrine:fixtures:load -n

## Accès à l'application

- Frontend : http://localhost:5173
- Backend API : http://localhost:8080

## Tester Api avec Swagger

http://localhost:8080/api/doc

## Tester rapidement l’API (Docker)

Tu peux aussi utiliser postman pour tester les endpoints

Login
```
curl -X POST http://localhost:8080/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"demo@example.com","password":"demo123"}'
```

Créer un devis

```
curl -X POST http://localhost:8080/api/quotes \
  -H "Authorization: Bearer <TOKEN>" \
  -H "Content-Type: application/json" \
  -d '{"basePrice":1000,"vehicleTypeCode":"ordinary"}'
```

Lister les devis

```
curl -X GET http://localhost:8080/api/quotes \
  -H "Authorization: Bearer <TOKEN>"
```

## Lancer les tests (Docker)

Il faut créer une DB pour test
docker compose exec db psql -U auction -d postgres -c "CREATE DATABASE auction_test;"

Puis lancer le test
docker compose exec backend php bin/console doctrine:migrations:migrate --env=test -n
docker compose exec backend php bin/phpunit

# Démarrage SANS Docker (local)

## Prérequis

- PHP 8.3+
- composer
- Symfony CLI (optionnel)
- PostgreSQL
- nmp
- node.js 18+ (20 recommandé)

### Backend

Créer backend/.env.local

```
APP_ENV=dev
APP_DEBUG=1
APP_SECRET=change_me

DATABASE_URL="postgresql://auction:auction@127.0.0.1:5432/auction?serverVersion=16"
```

Installation

cd backend
composer install

php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate -n
php bin/console lexik:jwt:generate-keypair
php bin/console doctrine:fixtures:load -n

Lancer le serveur:

symfony server:start
http://localhost:8080

### Frontend Vue 3 (local)

Créer frontend/.env.local :
et mettre: VITE_API_BASE_URL=http://localhost:8080

cd frontend
npm install
npm run dev

http://localhost:5173