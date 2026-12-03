FROM php:8.3-cli

# 1. Instala dependências do sistema, PostgreSQL (Supabase), Python e Xvfb (tela virtual)
RUN apt-get update && apt-get install -y \
    git curl zip unzip libpng-dev libonig-dev libxml2-dev libpq-dev \
    python3 python3-pip python3-venv xvfb wget gnupg

# 2. Instala extensões do PHP (incluindo pdo_pgsql para o Supabase)
RUN docker-php-ext-install pdo_pgsql pgsql mbstring exif pcntl bcmath gd

# 3. Instala o Google Chrome oficial no Linux
RUN wget -q -O - https://dl.google.com/linux/linux_signing_key.pub | gpg --dearmor -o /usr/share/keyrings/googlechrome-linux-keyring.gpg \
    && echo "deb [arch=amd64 signed-by=/usr/share/keyrings/googlechrome-linux-keyring.gpg] http://dl.google.com/linux/chrome/deb/ stable main" >> /etc/apt/sources.list.d/google.list \
    && apt-get update && apt-get install -y google-chrome-stable

# 4. Instala o Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 5. Copia os arquivos do projeto para o contêiner
WORKDIR /var/www
COPY . .

# 6. Instala dependências do Laravel e do Python (apontando para /python/requirements.txt)
RUN composer install --no-dev --optimize-autoloader
RUN python3 -m venv /opt/venv
ENV PATH="/opt/venv/bin:$PATH"
RUN pip install --no-cache-dir -r python/requirements.txt

# 7. Ajusta permissões do Laravel
RUN chmod -R 775 storage bootstrap/cache

# 8. Inicia o Queue Worker (para o Job BuscarProcessos) e o Site simultaneamente
CMD ["sh", "-c", "php artisan config:cache && xvfb-run --auto-servernum php artisan queue:work --timeout=320 & xvfb-run --auto-servernum php artisan serve --host=0.0.0.0 --port=${PORT:-8000}"]
