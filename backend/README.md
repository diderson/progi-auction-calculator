
### Endpoints principaux

| Méthode | Endpoint | Description |
|------|--------|------------|
| POST | `/api/auth/login` | Authentification (JWT) |
| GET | `/api/vehicle-types` | Types de véhicules |
| POST | `/api/quotes` | Créer un devis |
| GET | `/api/quotes` | Lister les devis |
| GET | `/api/quotes/{id}` | Détail d’un devis |

---

## Compte de démonstration

Après chargement des fixtures :

- **Email** : `demo@example.com`
- **Mot de passe** : `password`

---

## Démarrage avec Docker (recommandé)

### Prérequis
- Docker
- Docker Compose v2

### Installation

```bash
docker compose up -d --build
docker compose exec backend composer install
docker compose exec backend php bin/console lexik:jwt:generate-keypair
docker compose exec backend php bin/console doctrine:migrations:migrate -n
docker compose exec backend php bin/console doctrine:fixtures:load -n
