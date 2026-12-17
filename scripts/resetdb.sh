#!/usr/bin/env bash
# Écrase la base : supprime tout le schéma, relance les migrations puis les seeders.
# Les paramètres de connexion sont lus dans le .env.
set -euo pipefail

cd "$(dirname "$0")/.."

lire_env() {
    grep -E "^[[:space:]]*database\.default\.$1[[:space:]]*=" .env | tail -n 1 | cut -d '=' -f 2- | xargs
}

HOTE=$(lire_env hostname)
PORT=$(lire_env port)
UTILISATEUR=$(lire_env username)
BASE=$(lire_env database)
SCHEMA=$(lire_env schema)
export PGPASSWORD=$(lire_env password)

if [ -z "$SCHEMA" ] || [ "$SCHEMA" = "public" ]; then
    echo "Schéma absent ou 'public' dans le .env : abandon pour ne rien supprimer d'autre." >&2
    exit 1
fi

echo "Suppression du schéma $SCHEMA sur $HOTE/$BASE..."
psql -h "$HOTE" -p "${PORT:-5432}" -U "$UTILISATEUR" -d "$BASE" -v ON_ERROR_STOP=1 -q \
    -c "DROP SCHEMA IF EXISTS \"$SCHEMA\" CASCADE; CREATE SCHEMA \"$SCHEMA\";"

php spark migrate
php spark db:seed DatabaseSeeder

echo "Base réinitialisée."
