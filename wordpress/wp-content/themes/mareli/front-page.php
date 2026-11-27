<?php
/**
 * Home — visual Art Moveis sobre WooCommerce + WhatsApp.
 *
 * @package Mareli
 */

declare(strict_types=1);

get_header();

$shop_url = home_url('/produtos/');
$hero_img = 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=2000&q=85';
$essence_img = 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1200&q=85';

$pick_section = static function (string $key, int $limit = 8): array {
	if (function_exists('mareli_home_section_products')) {
		$curated = mareli_home_section_products($key, $limit);
		if ($curated) {
			return $curated;
		}
	}
	return [];
};

$featured = $pick_section('selecao', 8);
if (! $featured && function_exists('mareli_get_featured_products')) {
	$featured = mareli_get_featured_products(8);
}

$bestsellers = $pick_section('mais-vendidos', 8);
if (! $bestsellers && function_exists('mareli_get_bestseller_products')) {
	$bestsellers = mareli_get_bestseller_products(8);
}

$newest = $pick_section('novidades', 8);
if (! $newest && function_exists('wc_get_products')) {
	$newest = wc_get_products([
		'status'  => 'publish',
		'limit'   => 8,
		'orderby' => 'date',
		'order'   => 'DESC',
	]);
}

$on_sale = $pick_section('promocoes', 8);
if (! $on_sale && function_exists('wc_get_products')) {
	$on_sale = wc_get_products([
		'status'  => 'publish',
		'limit'   => 8,
		'orderby' => 'date',
		'order'   => 'DESC',
		'on_sale' => true,
	]);
}

$under_1000 = $pick_section('ate-1000', 8);
if (! $under_1000 && function_exists('wc_get_products')) {
	$candidates = wc_get_products([
		'status'  => 'publish',
		'limit'   => 40,
		'orderby' => 'price',
		'order'   => 'ASC',
	]);
	foreach ($candidates as $candidate) {
		if ($candidate instanceof WC_Product && (float) $candidate->get_price() > 0 && (float) $candidate->get_price() <= 1000) {
			$under_1000[] = $candidate;
			if (count($under_1000) >= 8) {
				break;
			}
		}
	}
}

if (! $featured) {
	$featured = $bestsellers ?: $newest;
}
if (! $on_sale) {
	$on_sale = $featured;
}
if (! $bestsellers) {
	$bestsellers = $featured;
}
if (! $newest) {
	$newest = $featured;
}
if (! $under_1000) {
	$under_1000 = array_values(array_filter($featured, static function ($p) {
		return $p instanceof WC_Product && (float) $p->get_price() <= 1000;
	}));
	if (! $under_1000) {
		$under_1000 = array_slice($featured, 0, 4);
	}
}

$rooms = [
	['Coleção completa', $shop_url],
	['Sala de estar', add_query_arg('category', 'sofas', $shop_url)],
	['Quarto', add_query_arg('category', 'camas', $shop_url)],
	['Escritório', add_query_arg('q', 'Escritório', $shop_url)],
	['Materiais', add_query_arg('q', 'Materiais', $shop_url)],
];

$discover = [
	['Promoções', add_query_arg('on_sale', '1', $shop_url)],
	['Mais vendidos', home_url('/#mais-vendidos')],
	['Novidades', home_url('/#novidades')],
	['Seleção da casa', home_url('/#selecao')],
	['Até R$ 1.000', home_url('/#ate-1000')],
	['Coleção completa', $shop_url],
];
$hero_cta_url = $discover[0][1];

/**
 * @param WC_Product[] $products
 */
$render_rail = static function (array $products, string $badge = '', bool $scroll = false, bool $auto = false): void {
	if ($scroll) {
		$classes = 'product-rail product-rail--scroll';
		if ($auto) {
			$classes .= ' product-rail--auto';
		}
		echo '<div class="' . esc_attr($classes) . '" data-product-rail' . ($auto ? ' data-rail-auto' : '') . '>';
		echo '<button type="button" class="product-rail__nav product-rail__nav--prev" data-rail-prev aria-label="Anterior">';
		echo '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>';
		echo '</button>';
		echo '<button type="button" class="product-rail__nav product-rail__nav--next" data-rail-next aria-label="Pr?ximo">';
		echo '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>';
		echo '</button>';
		echo '<div class="product-rail__track" data-rail-track tabindex="0">';
		$loop = $auto ? array_merge($products, $products) : $products;
		foreach ($loop as $product) {
			if ($product instanceof WC_Product && function_exists('mareli_art_product_card')) {
				echo '<div class="product-rail__item">';
				mareli_art_product_card($product, $badge);
				echo '</div>';
			}
		}
		echo '</div>';
		echo '</div>';
		return;
	}

	echo '<div class="product-rail">';
	foreach ($products as $product) {
		if ($product instanceof WC_Product && function_exists('mareli_art_product_card')) {
			mareli_art_product_card($product, $badge);
		}
	}
	echo '</div>';
};
?>
<main id="top">
	<section class="am-hero" aria-label="Sua casa. Seu tempo. Seu lugar.">
		<div class="am-hero__copy">
			<div class="am-hero__copy-inner" data-reveal>
				<p class="am-hero__eyebrow"><span aria-hidden="true"></span> Design para a vida real</p>
				<h1>Sua casa.<br>Seu tempo.<br><em>Seu lugar.</em></h1>
				<p class="am-hero__desc">Formas que acolhem. Texturas que aproximam. Móveis para viver a casa do seu jeito.</p>
				<a class="am-hero__cta" href="<?php echo esc_url($hero_cta_url); ?>">
					Explore a coleção
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
				</a>
				<p class="am-hero__footnote">O essencial é se sentir em casa.</p>
			</div>
		</div>
		<a class="am-hero__visual" href="<?php echo esc_url($hero_cta_url); ?>" aria-label="Ir para Promoções">
			<img src="<?php echo esc_url($hero_img); ?>" alt="">
			<div class="am-hero__shade"></div>
			<p class="am-hero__label">Inspiração para habitar</p>
			<div class="am-hero__caption">
				<div>
					<span>Espaços com significado</span>
					<p>Mais vida em cada detalhe.</p>
				</div>
			</div>
			<span class="am-hero__go" aria-hidden="true">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
			</span>
			<p class="am-hero__index">01 — A casa como refúgio</p>
		</a>
	</section>

	<section class="values-strip page-container" aria-label="Nossa maneira de pensar a casa">
		<div>
			<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M19 9V6a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v3"/><path d="M3 16a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-5a2 2 0 0 0-4 0v1.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V11a2 2 0 0 0-4 0z"/><path d="M5 18v2"/><path d="M19 18v2"/></svg>
			<p><strong>Design que acolhe</strong><span>Beleza e cotidiano no mesmo lugar.</span></p>
		</div>
		<div>
			<svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83z"/><path d="M2 12a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 12"/><path d="M2 17a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 17"/></svg>
			<p><strong>Texturas que se encontram</strong><span>Novas possibilidades de compor.</span></p>
		</div>
		<div>
			<svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M11 20a10 10 0 0 0 10-10A25.9 25.9 0 0 0 19.96 2.72a1 1 0 0 0-1.76-.33C15.83 5.5 13 5.5 9.8 6.1A7 7 0 0 0 11 20"/><path d="M2 21a5 5 0 0 1 2.91-4.54"/></svg>
			<p><strong>Seu jeito de morar</strong><span>Escolhas com espaço para você.</span></p>
		</div>
	</section>

	<section class="collection page-container" id="colecao" aria-label="Encontre o seu essencial.">
		<div class="collection__intro" data-reveal>
			<p class="eyebrow">Peças que conversam entre si</p>
			<h2>Encontre o seu essencial.</h2>
			<p>Peças que conversam entre si. E, principalmente, com você.</p>
		</div>

		<nav class="showcase-discovery" aria-label="Descobrir seleções de produtos">
			<?php foreach ($discover as [$label, $url]) : ?>
				<a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
			<?php endforeach; ?>
		</nav>

		<nav class="home-collection-navigation" aria-label="Explorar a coleção por ambiente">
			<?php foreach ($rooms as [$label, $url]) : ?>
				<a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
			<?php endforeach; ?>
			<a href="<?php echo esc_url($shop_url); ?>">
				Todos os departamentos
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
			</a>
		</nav>
	</section>

	<?php if ($on_sale) : ?>
	<section class="product-showcase page-container" id="promocoes" aria-label="Promoções.">
		<div class="showcase-head">
			<div>
				<p class="showcase-head__kicker">Um novo preço, outras possibilidades</p>
				<h2>Promoções<em>.</em></h2>
				<p>Peças com preço reduzido para dar forma aos seus planos.</p>
			</div>
			<a class="showcase-head__link" href="<?php echo esc_url(add_query_arg('on_sale', '1', $shop_url)); ?>">
				Ver todos
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg>
			</a>
		</div>
		<?php $render_rail($on_sale, 'Oferta'); ?>
	</section>
	<?php endif; ?>

	<?php if ($bestsellers) : ?>
	<section class="product-showcase page-container" id="mais-vendidos" aria-label="Mais vendidos.">
		<div class="showcase-head">
			<div>
				<p class="showcase-head__kicker">Escolhas que se repetem</p>
				<h2>Mais vendidos<em>.</em></h2>
				<p>Peças que mais acompanham o dia a dia da casa.</p>
			</div>
			<a class="showcase-head__link" href="<?php echo esc_url($shop_url); ?>">Ver todos</a>
		</div>
		<?php $render_rail($bestsellers, '', true); ?>
	</section>
	<?php endif; ?>

	<?php if ($newest) : ?>
	<section class="product-showcase page-container" id="novidades" aria-label="Novidades.">
		<div class="showcase-head">
			<div>
				<p class="showcase-head__kicker">Chegando agora</p>
				<h2>Novidades<em>.</em></h2>
				<p>Novas formas de compor o ambiente — explore as peças recentes.</p>
			</div>
			<a class="showcase-head__link" href="<?php echo esc_url($shop_url); ?>">Ver todos</a>
		</div>
		<?php $render_rail($newest, '', true, true); ?>
	</section>
	<?php endif; ?>

	<?php if ($featured) : ?>
	<section class="product-showcase page-container" id="selecao" aria-label="Seleção da casa.">
		<div class="showcase-head">
			<div>
				<p class="showcase-head__kicker">No nosso olhar</p>
				<h2>Seleção da casa<em>.</em></h2>
				<p>Peças em destaque no nosso olhar sobre o morar. Encontre as suas favoritas.</p>
			</div>
			<a class="showcase-head__link" href="<?php echo esc_url($shop_url); ?>">Ver todos</a>
		</div>
		<?php $render_rail($featured, 'Escolha da casa', true); ?>
	</section>
	<?php endif; ?>

	<?php if ($under_1000) : ?>
	<section class="product-showcase page-container" id="ate-1000" aria-label="Até R$ 1.000.">
		<div class="showcase-head">
			<div>
				<p class="showcase-head__kicker">Comece pelos detalhes</p>
				<h2>Até R$ 1.000<em>.</em></h2>
				<p>Móveis e materiais de até R$ 1.000 para transformar os detalhes do dia a dia.</p>
			</div>
			<a class="showcase-head__link" href="<?php echo esc_url(add_query_arg('max_price', '1000', $shop_url)); ?>">Ver todos</a>
		</div>
		<?php $render_rail($under_1000); ?>
	</section>
	<?php endif; ?>

	<section class="editorial-section" id="essencia" aria-labelledby="essence-title">
		<div class="editorial-image">
			<img src="<?php echo esc_url($essence_img); ?>" alt="Ambiente de tons claros com peças de madeira e luz natural" loading="lazy" decoding="async">
			<span>Art Moveis / Nossa essência</span>
		</div>
		<div class="editorial-copy" data-reveal>
			<span class="eyebrow">Menos excesso. Mais significado.</span>
			<h2 id="essence-title">A beleza de<br><em>pertencer.</em></h2>
			<p>Acreditamos em uma casa que acompanha a vida. Um lugar de encontros, de pausas e de pequenos rituais que tornam cada dia seu.</p>
			<p>Nossa coleção aproxima linhas simples, tons naturais e materiais cheios de personalidade. Para você combinar, reinventar e se sentir em casa.</p>
			<a class="editorial-link" href="<?php echo esc_url($shop_url); ?>">
				Encontre peças para a sua história
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
			</a>
		</div>
	</section>

	<section class="closing-band page-container">
		<h2>Há um lugar para o que importa.</h2>
		<p>Design que faz parte da vida. Peças que encontram o seu lugar.</p>
		<a class="btn" href="<?php echo esc_url($shop_url); ?>">Faça da casa o seu lugar</a>
	</section>

	<?php get_template_part('template-parts/contact-band'); ?>
</main>
<?php
get_footer();
