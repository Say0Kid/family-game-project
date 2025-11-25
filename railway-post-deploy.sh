#!/bin/bash
# Script post-déploiement pour Railway

# Exécuter les migrations
php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration

# Créer l'utilisateur admin (si n'existe pas)
php bin/console app:create-user admin@familygame.com admin123 --admin || echo "Admin already exists"

echo "✅ Post-deployment completed!"
