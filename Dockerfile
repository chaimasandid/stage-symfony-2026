# Dockerfile pour Symfony sur Render
FROM php:8.2-cli

# Installe les dépendances système
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libzip-dev \
    zip \
    unzip

# Installation de Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copie de l'application
WORKDIR /app
COPY . .

# Installation des dépendances PHP
RUN composer install --no-dev --optimize-autoloader

# Exposition du port (Render utilisera $PORT)
EXPOSE 8080

# Commande de démarrage
CMD ["php", "-S", "0.0.0.0:8080", "-t", "public"]