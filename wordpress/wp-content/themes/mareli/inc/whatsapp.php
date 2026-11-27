<?php
/**
 * Helpers de WhatsApp (contato). Compra principal = checkout Mercado Pago.
 *
 * @package Mareli
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
	exit;
}

// Compra no site via WooCommerce checkout (PIX / cart?o transparente).
// WhatsApp permanece apenas como canal de atendimento nas p?ginas de contato.
