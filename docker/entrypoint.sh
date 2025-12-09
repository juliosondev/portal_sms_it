#!/bin/bash
set -e

# Verifica se Laravel já existe
if [ ! -f "artisan" ]; then
    echo "Laravel não encontrado, criando projeto..."
    composer create-project laravel/laravel .
fi

# Configura .env para MySQL automaticamente
ENV_FILE=".env"
if [ ! -f "$ENV_FILE" ]; then
    cp .env.example $ENV_FILE
fi

sed -i "s/DB_DATABASE=.*/DB_DATABASE=portal_sms/" $ENV_FILE
sed -i "s/DB_USERNAME=.*/DB_USERNAME=root/" $ENV_FILE
sed -i "s/DB_PASSWORD=.*/DB_PASSWORD=root/" $ENV_FILE
sed -i "s/DB_HOST=.*/DB_HOST=mysql/" $ENV_FILE
sed -i "s/SESSION_DRIVER=.*/SESSION_DRIVER=file/" $ENV_FILE

# Ajusta permissões
chown -R www-data:www-data /var/www/portal_sms

# Executa o comando padrão
exec "$@"
