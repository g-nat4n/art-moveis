<?php
/**
 * Curadoria das seções da home.
 *
 * @package Mareli_Core
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Seções da home que o Atelier pode curar.
 *
 * @return array<string, array{label:string,blurb:string}>
 */
function mareli_home_section_defs(): array {
	return [
		'promocoes'      => [
			'label' => 'Promoções',
			'blurb' => 'Peças com preço em destaque no bloco Promoções da home.',
		],
		'mais-vendidos'  => [
			'label' => 'Mais vendidos',
			'blurb' => 'Carrossel de mais vendidos na home.',
		],
		'novidades'      => [
			'label' => 'Novidades',
			'blurb' => 'Peças recentes / lançamentos na home.',
		],
		'selecao'        => [
			'label' => 'Seleção da casa',
			'blurb' => 'Escolhas em destaque no olhar da loja.',
		],
		'ate-1000'       => [
			'label' => 'Até R$ 1.000',
			'blurb' => 'Seleção acessível (pode incluir peças acima se quiser forçar).',
		],
	];
}

/**
 * @return array<string, array<int, int>>
 */
function mareli_home_sections_get(): array {
	$raw = get_option('mareli_home_sections', []);
	if (! is_array($raw)) {
		$raw = [];
	}
	$out = [];
	foreach (array_keys(mareli_home_section_defs()) as $key) {
		$ids = isset($raw[$key]) && is_array($raw[$key]) ? array_map('absint', $raw[$key]) : [];
		$out[$key] = array_values(array_unique(array_filter($ids)));
	}

	// Compat: mais-vendidos herda mareli_bestsellers se ainda vazio.
	if (! $out['mais-vendidos']) {
		$legacy = get_option('mareli_bestsellers', []);
		if (is_array($legacy) && $legacy) {
			$out['mais-vendidos'] = array_values(array_unique(array_map('absint', $legacy)));
		}
	}

	return $out;
}

/**
 * @param array<string, array<int, int>> $sections
 */
function mareli_home_sections_save(array $sections): void {
	$clean = [];
	foreach (array_keys(mareli_home_section_defs()) as $key) {
		$ids = isset($sections[$key]) && is_array($sections[$key]) ? array_map('absint', $sections[$key]) : [];
		$clean[$key] = array_values(array_unique(array_filter($ids)));
	}
	update_option('mareli_home_sections', $clean, false);

	// Mantém best-sellers legado sincronizado.
	update_option('mareli_bestsellers', $clean['mais-vendidos'], false);
	if (function_exists('mareli_atelier_list_products')) {
		foreach (mareli_atelier_list_products() as $product) {
			$id = $product->get_id();
			$is_best = in_array($id, $clean['mais-vendidos'], true);
			update_post_meta($id, '_mareli_bestseller', $is_best ? 'yes' : 'no');
			$want_featured = in_array($id, $clean['selecao'], true);
			if ((bool) $product->get_featured() !== $want_featured) {
				$product->set_featured($want_featured);
				$product->save();
			}
		}
	}
}

/**
 * @return array<int, WC_Product>
 */
function mareli_home_section_products(string $section, int $limit = 8): array {
	if (! function_exists('wc_get_products')) {
		return [];
	}
	$sections = mareli_home_sections_get();
	$ids = $sections[$section] ?? [];
	if (! $ids) {
		return [];
	}
	$ids = array_slice($ids, 0, max(1, $limit));
	$items = wc_get_products([
		'status'  => 'publish',
		'include' => $ids,
		'orderby' => 'include',
		'limit'   => count($ids),
	]);
	return is_array($items) ? $items : [];
}
