<?php
/**
 * Departamentos do mega menu (paridade Art Moveis).
 *
 * @package Mareli
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
	exit;
}

/**
 * @return array<int, array{slug:string,name:string,types:array<int,string>,category?:string}>
 */
function mareli_nav_departments(): array {
	return [
		[
			'slug'     => 'sala-de-estar',
			'name'     => 'Sala de estar',
			'category' => 'sofas',
			'types'    => ['Sofás', 'Poltronas', 'Racks', 'Painéis para TV', 'Mesas de centro', 'Mesas laterais', 'Aparadores', 'Estantes', 'Cadeiras', 'Puffs'],
		],
		[
			'slug'     => 'quarto',
			'name'     => 'Quarto',
			'category' => 'camas',
			'types'    => ['Guarda-roupas', 'Camas', 'Cômodas', 'Mesas de cabeceira', 'Penteadeiras', 'Cabeceiras', 'Sapateiras'],
		],
		[
			'slug'  => 'cozinha',
			'name'  => 'Cozinha',
			'types' => ['Cozinhas completas', 'Armários de cozinha', 'Balcões de cozinha', 'Armários aéreos', 'Fruteiras', 'Bancadas'],
		],
		[
			'slug'     => 'sala-de-jantar',
			'name'     => 'Sala de jantar',
			'category' => 'mesas',
			'types'    => ['Conjuntos de jantar', 'Mesas de jantar', 'Cadeiras', 'Buffets', 'Aparadores', 'Cristaleiras'],
		],
		[
			'slug'  => 'escritorio',
			'name'  => 'Escritório',
			'types' => ['Escrivaninhas', 'Cadeiras de escritório', 'Estantes', 'Gaveteiros', 'Armários de escritório'],
		],
		[
			'slug'  => 'banheiro',
			'name'  => 'Banheiro',
			'types' => ['Gabinetes de banheiro', 'Armários de banheiro', 'Espelheiras'],
		],
		[
			'slug'  => 'infantil',
			'name'  => 'Infantil e bebê',
			'types' => ['Berços', 'Camas infantis', 'Guarda-roupas infantis', 'Cômodas infantis', 'Escrivaninhas infantis'],
		],
		[
			'slug'  => 'area-de-servico',
			'name'  => 'Área de serviço',
			'types' => ['Armários multiuso', 'Balcões de lavanderia', 'Tábuas de passar', 'Organizadores'],
		],
		[
			'slug'  => 'jardim',
			'name'  => 'Jardim e varanda',
			'types' => ['Conjuntos de jardim', 'Mesas de jardim', 'Cadeiras de jardim', 'Bancos', 'Espreguiçadeiras'],
		],
		[
			'slug'  => 'materiais',
			'name'  => 'Materiais',
			'types' => ['Painéis MDF', 'Madeiras', 'Ferragens', 'Acabamentos'],
		],
	];
}

function mareli_shop_url(array $args = []): string {
	$base = home_url('/produtos/');
	return $args ? add_query_arg($args, $base) : $base;
}

function mareli_department_url(array $dept): string {
	if (! empty($dept['category'])) {
		return mareli_shop_url(['category' => $dept['category']]);
	}
	return mareli_shop_url(['q' => $dept['name']]);
}

function mareli_department_type_url(string $type): string {
	$known = [
		'Sofás'                 => ['category' => 'sofas'],
		'Poltronas'             => ['category' => 'cadeiras-e-poltronas'],
		'Cadeiras'              => ['category' => 'cadeiras-e-poltronas'],
		'Camas'                 => ['category' => 'camas'],
		'Racks'                 => ['category' => 'estantes-e-racks'],
		'Estantes'              => ['category' => 'estantes-e-racks'],
		'Aparadores'            => ['category' => 'aparadores'],
		'Mesas de centro'       => ['category' => 'mesas'],
		'Mesas de jantar'       => ['category' => 'mesas'],
		'Mesas laterais'        => ['category' => 'mesas'],
	];
	if (isset($known[$type])) {
		return mareli_shop_url($known[$type]);
	}
	return mareli_shop_url(['q' => $type]);
}
