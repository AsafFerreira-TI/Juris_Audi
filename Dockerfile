FROM php:8.3-cli

# 1. Instala dependências do sistema, PostgreSQL (Supabase), Python, Node.js/NPM e Xvfb
RUN apt-get update && apt-get install -y \
    git curl zip unzip libzip-dev libicu-dev libpng-dev libonig-dev libxml2-dev libpq-dev \
    python3 python3-pip python3-venv xvfb wget nodejs npm

# 2. Instala extensões do PHP (Supabase + Firebase SDK + Laravel)
RUN docker-php-ext-install pdo_pgsql pgsql zip intl mbstring exif pcntl bcmath gd

# 3. Instala o Google Chrome oficial diretamente pelo pacote .deb
RUN wget -q https://dl.google.com/linux/direct/google-chrome-stable_current_amd64.deb \
    && apt-get install -y ./google-chrome-stable_current_amd64.deb \
    && rm google-chrome-stable_current_amd64.deb

# 4. Instala o Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 5. Copia os arquivos do projeto para o contêiner
WORKDIR /var/www
COPY . .

# 6. Instala dependências do Laravel, compila o Frontend (Vite/Tailwind) e instala Python
RUN composer install --no-dev --optimize-autoloader
RUN npm install && npm run build
RUN python3 -m venv /opt/venv
ENV PATH="/opt/venv/bin:$PATH"
RUN pip install --no-cache-dir -r python/requirements.txt

# 7. Ajusta permissões do Laravel
RUN chmod -R 775 storage bootstrap/cache

# 8. Inicia o Queue Worker (BuscarProcessos) e o servidor Web simultaneamente
CMD ["sh", "-c", "php artisan config:cache && xvfb-run --auto-servernum php artisan queue:work --timeout=320 & xvfb-run --auto-servernum php artisan serve --host=0.0.0.0 --port=${PORT:-8000}"]
