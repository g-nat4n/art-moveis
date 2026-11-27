#!/usr/bin/env bash
set -euo pipefail

if [[ -n "${RENDER_EXTERNAL_URL:-}" ]]; then
  export WP_HOME="${RENDER_EXTERNAL_URL}"
  export WP_SITEURL="${RENDER_EXTERNAL_URL}"
fi

# Host MySQL no Render às vezes vem sem porta
if [[ -n "${WORDPRESS_DB_HOST:-}" && -n "${WORDPRESS_DB_PORT:-}" && "${WORDPRESS_DB_HOST}" != *:* ]]; then
  export WORDPRESS_DB_HOST="${WORDPRESS_DB_HOST}:${WORDPRESS_DB_PORT}"
fi

export WORDPRESS_CONFIG_EXTRA="${WORDPRESS_CONFIG_EXTRA:-}
define('FS_METHOD', 'direct');
define('WP_MEMORY_LIMIT', '256M');
if (!defined('FORCE_SSL_ADMIN')) { define('FORCE_SSL_ADMIN', true); }
if (isset(\$_SERVER['HTTP_X_FORWARDED_PROTO']) && \$_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
  \$_SERVER['HTTPS'] = 'on';
}
if (getenv('WP_HOME')) { define('WP_HOME', getenv('WP_HOME')); }
if (getenv('WP_SITEURL')) { define('WP_SITEURL', getenv('WP_SITEURL')); }
"

sync_theme_plugin() {
  mkdir -p /var/www/html/wp-content/themes /var/www/html/wp-content/plugins
  rm -rf /var/www/html/wp-content/themes/mareli /var/www/html/wp-content/plugins/mareli-core
  cp -a /opt/art-moveis/themes/mareli /var/www/html/wp-content/themes/mareli
  cp -a /opt/art-moveis/plugins/mareli-core /var/www/html/wp-content/plugins/mareli-core
  chown -R www-data:www-data \
    /var/www/html/wp-content/themes/mareli \
    /var/www/html/wp-content/plugins/mareli-core 2>/dev/null || true
}

bootstrap_wp() {
  local WP="wp --allow-root --path=/var/www/html"
  echo "[art-moveis] aguardando arquivos do WordPress..."
  for _ in $(seq 1 90); do
    [[ -f /var/www/html/wp-settings.php ]] && break
    sleep 2
  done

  sync_theme_plugin

  echo "[art-moveis] aguardando MySQL..."
  for _ in $(seq 1 120); do
    if $WP db check >/dev/null 2>&1; then
      break
    fi
    sleep 2
  done

  if ! $WP core is-installed >/dev/null 2>&1; then
    echo "[art-moveis] instalando WordPress..."
    $WP core install \
      --url="${WP_HOME:-http://localhost}" \
      --title="${WP_SITE_TITLE:-Art Moveis}" \
      --admin_user="${WP_ADMIN_USER:-admin}" \
      --admin_password="${WP_ADMIN_PASSWORD:-ArtMoveis2026!}" \
      --admin_email="${WP_ADMIN_EMAIL:-admin@artmoveis.local}" \
      --skip-email || true
  fi

  if [[ -n "${WP_HOME:-}" ]]; then
    $WP option update home "${WP_HOME}" || true
    $WP option update siteurl "${WP_SITEURL:-$WP_HOME}" || true
  fi

  if ! $WP plugin is-installed woocommerce >/dev/null 2>&1; then
    $WP plugin install woocommerce --activate || true
  else
    $WP plugin activate woocommerce || true
  fi

  if ! $WP plugin is-installed woocommerce-mercadopago >/dev/null 2>&1; then
    $WP plugin install https://downloads.wordpress.org/plugin/woocommerce-mercadopago.latest-stable.zip --activate || true
  else
    $WP plugin activate woocommerce-mercadopago || true
  fi

  $WP plugin activate mareli-core || true
  $WP theme activate mareli || true
  $WP rewrite structure '/%postname%/' --hard || true
  $WP rewrite flush --hard || true
  $WP option update blogdescription "Seu jeito de morar" || true
  $WP option update timezone_string "America/Sao_Paulo" || true
  $WP option update woocommerce_default_country "BR:PR" || true
  $WP option update woocommerce_currency "BRL" || true

  # Reaplica sync (disco pode ter sobrescrito no 1º boot)
  sync_theme_plugin
  $WP theme activate mareli || true
  $WP plugin activate mareli-core || true

  echo "[art-moveis] pronto."
}

# Bootstrap em paralelo enquanto o Apache sobe
bootstrap_wp &

exec docker-entrypoint.sh "$@"
