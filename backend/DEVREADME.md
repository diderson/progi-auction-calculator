# Progi Auction Calculator

Run locally:
docker compose up --build

Backend: http://localhost:8080
Frontend: http://localhost:5173

Login: demo@auction.test / password

Générer migration + migrer
docker compose exec backend php bin/console make:migration
docker compose exec backend php bin/console doctrine:migrations:migrate

Charger les fixtures (Attention : ça vide la DB)
docker compose exec backend php bin/console doctrine:fixtures:load


Générer les clés JWT (dans le container)

docker compose exec backend sh -lc 'mkdir -p config/jwt \
 && openssl genrsa -out config/jwt/private.pem 4096 \
 && openssl rsa -pubout -in config/jwt/private.pem -out config/jwt/public.pem'

create DB for test
docker compose exec db psql -U auction -d postgres -c "CREATE DATABASE auction_test;"

current api:

docker compose exec backend php bin/console debug:router | grep api

force env for test
docker compose exec -e APP_ENV=test -e APP_RUNTIME_ENV=test backend php bin/phpunit --filter unauthorized



