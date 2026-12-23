Siapkan deploy Laravel ke Vercel sebagai container. Buat persis:

File Dockerfile.vercel:
FROM dunglas/frankenphp:1-php8.4-bookworm AS base
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && install-php-extensions intl zip pdo_pgsql
WORKDIR /app
FROM base AS vendor
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY . .
RUN mkdir -p storage/framework/cache storage/framework/sessions \
 storage/framework/views bootstrap/cache \
 && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
FROM node:22-bookworm-slim AS assets
WORKDIR /app
COPY --from=vendor /app /app
RUN npm ci && npm run build
FROM base
COPY --from=vendor /app /app
COPY --from=assets /app/public/build /app/public/build
COPY Caddyfile /etc/frankenphp/Caddyfile
RUN chown -R www-data:www-data storage bootstrap/cache /config/caddy /data/caddy \
 && setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp
USER www-data
CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]

File Caddyfile:
:{$PORT:80} {
 root * /app/public
 encode zstd gzip
 php_server {
  try_files {path} index.php
 }
}

File vercel.json:
{
 "$schema": "https://openapi.vercel.sh/vercel.json",
 "services": {
  "app": { "root": ".", "entrypoint": "Dockerfile.vercel", "runtime": "container" }
 },
 "rewrites": [{ "source": "/(.*)", "destination": { "service": "app" } }]
}

File .dockerignore:
.git
.env
.env.*
node_modules
vendor
public/hot
public/storage

Lalu di bootstrap/app.php, di dalam withMiddleware, tambahkan:
$middleware->trustProxies(at: '*');