FROM wordpress:php8.2-apache

# WP-CLI + unzip para instalar plugins no boot
RUN apt-get update \
  && apt-get install -y --no-install-recommends less mariadb-client unzip curl \
  && curl -fsSL -o /usr/local/bin/wp https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar \
  && chmod +x /usr/local/bin/wp \
  && rm -rf /var/lib/apt/lists/*

# Tema + plugin do repositório (copiados para o volume no entrypoint)
COPY wordpress/wp-content/themes/mareli /opt/art-moveis/themes/mareli
COPY wordpress/wp-content/plugins/mareli-core /opt/art-moveis/plugins/mareli-core
COPY wordpress/docker/render-entrypoint.sh /usr/local/bin/render-entrypoint.sh
RUN chmod +x /usr/local/bin/render-entrypoint.sh \
  && chown -R www-data:www-data /opt/art-moveis

ENV WP_ADMIN_USER=admin \
    WP_ADMIN_PASSWORD=ArtMoveis2026! \
    WP_ADMIN_EMAIL=admin@artmoveis.local \
    WP_SITE_TITLE="Art Moveis"

ENTRYPOINT ["render-entrypoint.sh"]
CMD ["apache2-foreground"]
