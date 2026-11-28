# syntax=docker/dockerfile:1

# =============================================================================
# Stage 1: Build dependencies with Composer
# =============================================================================
FROM php:8.4.28-cli-alpine AS builder

# Install build dependencies for PHP extensions
RUN apk add --no-cache \
    git \
    unzip \
    icu-dev \
    libzip-dev \
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    curl-dev \
    oniguruma-dev

# Install PHP extensions needed for Composer and the app
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        intl \
        gd \
        zip \
        opcache \
        mbstring \
        curl

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /build

# Copy composer files first for better layer caching
COPY composer.json composer.lock ./

# Install production dependencies only
RUN composer install \
    --no-dev \
    --prefer-dist \
    --no-interaction \
    --optimize-autoloader \
    --no-scripts

# Copy the rest of the application
COPY . .

# Run post-install scripts if needed
RUN composer dump-autoload --optimize --no-dev

# =============================================================================
# Stage 2: Production image with Apache
# =============================================================================
FROM php:8.4.28-apache AS production

# Set build arguments and labels
ARG BUILD_DATE
ARG VCS_REF
ARG VERSION=latest

LABEL org.opencontainers.image.title="Pathary" \
      org.opencontainers.image.description="Self-hosted group movie tracking web application (fork of Movary)" \
      org.opencontainers.image.url="https://github.com/benjaminmue/pathary" \
      org.opencontainers.image.source="https://github.com/benjaminmue/pathary" \
      org.opencontainers.image.version="${VERSION}" \
      org.opencontainers.image.created="${BUILD_DATE}" \
      org.opencontainers.image.revision="${VCS_REF}"

# Prevent interactive prompts during package installation
ENV DEBIAN_FRONTEND=noninteractive

# Install dependencies and compile PHP extensions. The -dev packages are only
# needed to compile; afterwards they are purged again and only the shared
# libraries the extensions link against stay (same approach as the official
# php images). apt-get upgrade pulls Debian security fixes that are newer than
# the base image, so a rebuild fixes them without a new PHP tag.
RUN set -eux; \
    apt-get -o Acquire::Retries=5 -o Acquire::http::Timeout=30 update --allow-releaseinfo-change; \
    apt-get upgrade -y --no-install-recommends; \
    apt-get install -y --no-install-recommends cron; \
    savedAptMark="$(apt-mark showmanual)"; \
    apt-get install -y --no-install-recommends \
        libicu-dev \
        libzip-dev \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libpng-dev \
        libcurl4-openssl-dev \
        libonig-dev \
    ; \
    docker-php-ext-configure gd --with-freetype --with-jpeg; \
    docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        intl \
        gd \
        zip \
        opcache \
        mbstring \
        curl \
    ; \
    # Keep exactly the runtime libraries the compiled extensions need. The
    # compiler toolchain the base image ships ($PHPIZE_DEPS: gcc, libc6-dev,
    # linux-libc-dev, perl via dpkg-dev) goes as well; nothing compiles at runtime.
    apt-mark auto '.*' > /dev/null; \
    [ -z "$savedAptMark" ] || apt-mark manual $savedAptMark; \
    for pkg in $PHPIZE_DEPS libc6-dev; do \
        if dpkg-query -W -f='${Status}' "$pkg" 2>/dev/null | grep -q 'install ok installed'; then apt-mark auto "$pkg"; fi; \
    done; \
    find /usr/local -type f -executable -exec ldd '{}' ';' \
        | awk '/=>/ { so = $(NF-1); if (index(so, "/usr/local/") == 1) { next }; gsub("^/(usr/)?", "", so); printf "*%s\n", so }' \
        | sort -u \
        | xargs -r dpkg-query --search \
        | grep -v '^diversion by ' \
        | cut -d: -f1 \
        | sort -u \
        | xargs -r apt-mark manual; \
    apt-get purge -y --auto-remove -o APT::AutoRemove::RecommendsImportant=false; \
    rm -rf /var/lib/apt/lists/*; \
    # Every extension must still load without the -dev packages.
    for ext in pdo_mysql intl gd zip mbstring curl 'Zend OPcache'; do \
        php -m | grep -qix "$ext" || { echo "extension $ext missing" >&2; exit 1; }; \
    done; \
    if dpkg -l | awk '$1 == "ii" { print $2 }' | grep -E -- '-dev(:|$)'; then echo "build packages left in the image" >&2; exit 1; fi

# Configure Apache
ENV APACHE_DOCUMENT_ROOT=/app/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Enable Apache modules. remoteip restores the client address behind a reverse
# proxy; its trusted proxy list is rendered from TRUSTED_PROXIES at container
# start (docker/entrypoint.sh), so nothing is trusted by default.
RUN a2enmod rewrite headers remoteip

# Configure Apache for .htaccess and security
RUN { \
    echo '<Directory /app/public>'; \
    echo '    Options -Indexes +FollowSymLinks'; \
    echo '    AllowOverride All'; \
    echo '    Require all granted'; \
    echo '</Directory>'; \
} > /etc/apache2/conf-available/pathary.conf \
    && a2enconf pathary

# Configure PHP for production
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Configure OPcache for production
RUN { \
    echo 'opcache.enable=1'; \
    echo 'opcache.memory_consumption=128'; \
    echo 'opcache.interned_strings_buffer=8'; \
    echo 'opcache.max_accelerated_files=10000'; \
    echo 'opcache.revalidate_freq=0'; \
    echo 'opcache.validate_timestamps=0'; \
    echo 'opcache.save_comments=1'; \
    echo 'opcache.fast_shutdown=1'; \
} > /usr/local/etc/php/conf.d/opcache-recommended.ini

# Configure PHP settings
RUN { \
    echo 'upload_max_filesize=20M'; \
    echo 'post_max_size=25M'; \
    echo 'memory_limit=256M'; \
    echo 'max_execution_time=120'; \
    echo 'expose_php=Off'; \
    # Not used by Pathary; disabled as hardening after CVE-2026-109618/-109619.
    echo 'session.upload_progress.enabled=0'; \
} > /usr/local/etc/php/conf.d/pathary.ini

# Refuse to build on a PHP release older than the CVE-2026-109618/-109619 fix,
# e.g. from a stale cache or a reverted base image tag.
RUN php -r 'exit(version_compare(PHP_VERSION, "8.4.28", ">=") ? 0 : 1);' \
    || { echo "PHP $(php -r 'echo PHP_VERSION;') is older than 8.4.28" >&2; exit 1; }

# Set working directory
WORKDIR /app

# Copy application from builder stage
COPY --from=builder /build /app

# Code stays root-owned and read-only for the web server, so a compromised PHP
# process cannot rewrite the application. Only storage/ (logs, uploads, image
# cache, Twig cache, cron environment) is writable for www-data.
RUN mkdir -p /app/storage/logs /app/storage/app/public /app/storage/profile-images /app/storage/cache \
    && chown -R root:root /app \
    && chmod -R u=rwX,go=rX /app \
    && chown -R www-data:www-data /app/storage \
    && chmod -R 775 /app/storage

# Scheduled jobs: a single /etc/cron.d entry that runs them as www-data.
COPY docker/cron/pathary-sync /etc/cron.d/pathary-sync
RUN chmod 0644 /etc/cron.d/pathary-sync

# Copy entrypoint script
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Expose port 80
EXPOSE 80

# Health check: /healthz verifies database, migrations and storage without a
# session and without rendering the home page.
HEALTHCHECK --interval=30s --timeout=5s --start-period=30s --retries=3 \
    CMD curl -fsS -o /dev/null http://localhost/healthz || exit 1

# Set entrypoint
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["apache2-foreground"]
