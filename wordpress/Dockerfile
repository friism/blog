FROM php:fpm-alpine AS base

RUN apk add --no-cache mariadb-client

# PHP extensions WordPress wants: https://make.wordpress.org/hosting/handbook/server-environment/#php-extensions
# (no imagick: WordPress falls back to GD for image editing and thumbnails)
RUN set -eux; \
	apk add --no-cache --virtual .build-deps $PHPIZE_DEPS \
		freetype-dev icu-dev libavif-dev libjpeg-turbo-dev libpng-dev libwebp-dev libzip-dev; \
	docker-php-ext-configure gd --with-avif --with-freetype --with-jpeg --with-webp; \
	docker-php-ext-install -j "$(nproc)" bcmath exif gd intl mysqli zip; \
	runDeps="$(scanelf --needed --nobanner --format '%n#p' --recursive "$(php-config --extension-dir)" \
		| tr ',' '\n' | sort -u \
		| awk 'system("[ -e /usr/local/lib/" $1 " ]") == 0 { next } { print "so:" $1 }')"; \
	apk add --no-network --virtual .wordpress-phpexts-rundeps $runDeps; \
	apk del --no-network .build-deps; \
	[ -z "$(php --version 2>&1 >/dev/null)" ]

COPY uploads.ini /usr/local/etc/php/conf.d/uploads.ini
COPY opcache.ini /usr/local/etc/php/conf.d/opcache-recommended.ini
COPY zzz_blog.conf /usr/local/etc/php-fpm.d/zzz_blog.conf
COPY --chmod=755 init.sh wipe-posts.sh /admin/
ADD --chmod=755 https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar /usr/local/bin/wp

ENV WORDPRESS_VERSION=7.1.5
RUN set -eux; \
	curl -fsSL "https://wordpress.org/wordpress-${WORDPRESS_VERSION}.tar.gz" | tar -xz -C /var/www/html --strip-components=1; \
	rm -rf /var/www/html/wp-content/themes/* /var/www/html/wp-content/plugins/hello.php; \
	mkdir -p /var/www/html/wp-content/uploads; \
	chown -R www-data:www-data /var/www/html

USER www-data
VOLUME /var/www/html
ENTRYPOINT ["sh", "-c", "/admin/init.sh && exec php-fpm"]

FROM base AS dev

FROM base AS prod
COPY friism /var/www/html/wp-content/themes/friism
COPY claude /var/www/html/wp-content/themes/claude
