<?php
/**
 * Header — visual Art Moveis.
 *
 * @package Mareli
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
	exit;
}

$account_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : home_url('/minha-conta/');
$cart_url    = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/carrinho/');
$shop_url    = home_url('/produtos/');
$logo_url    = MARELI_THEME_URI . '/assets/img/brand/logo-navbar.png';
$departments = function_exists('mareli_nav_departments') ? mareli_nav_departments() : [];
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="topo" data-site-header>
	<div class="container-main site-header__inner">
		<button type="button" class="icon-btn menu-toggle" data-menu-toggle aria-expanded="false" aria-label="<?php esc_attr_e('Abrir menu', 'mareli'); ?>">
			<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 5h16M4 12h16M4 19h16"/></svg>
		</button>

		<a class="site-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Art Moveis, página inicial">
			<img class="site-brand__logo" src="<?php echo esc_url($logo_url); ?>" alt="Art Moveis" width="226" height="60" decoding="async">
			<span class="site-brand__mark">ART MOVEIS</span>
			<span class="site-brand__sub">Móveis e Decoração</span>
		</a>

		<nav class="nav-primary" aria-label="<?php esc_attr_e('Menu principal', 'mareli'); ?>">
			<a class="nav-link" href="<?php echo esc_url(home_url('/')); ?>">Início</a>

			<div class="nav-mega" data-nav-mega>
				<button type="button" class="nav-link nav-mega__btn" data-nav-mega-btn aria-expanded="false" aria-haspopup="true">
					Departamentos
					<svg class="nav-mega__chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
				</button>
				<div class="nav-mega__panel" data-nav-mega-panel hidden>
					<div class="nav-mega__cols">
						<div class="nav-mega__list" role="list">
							<p class="nav-mega__eyebrow">Escolha um ambiente</p>
							<?php foreach ($departments as $index => $dept) : ?>
								<button
									type="button"
									class="nav-mega__item<?php echo $index === 0 ? ' is-active' : ''; ?>"
									data-mega-dept="<?php echo esc_attr($dept['slug']); ?>"
									aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>"
								>
									<span><?php echo esc_html($dept['name']); ?></span>
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
								</button>
							<?php endforeach; ?>
							<a class="nav-mega__all" href="<?php echo esc_url($shop_url); ?>">
								Ver todos os departamentos
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
							</a>
						</div>
						<div class="nav-mega__detail">
							<?php foreach ($departments as $index => $dept) : ?>
								<div class="nav-mega__types<?php echo $index === 0 ? ' is-active' : ''; ?>" data-mega-types="<?php echo esc_attr($dept['slug']); ?>" <?php echo $index === 0 ? '' : 'hidden'; ?>>
									<p class="nav-mega__eyebrow"><?php echo esc_html($dept['name']); ?> — Tipos de produtos</p>
									<ul>
										<?php foreach ($dept['types'] as $type) : ?>
											<li>
												<a href="<?php echo esc_url(mareli_department_type_url($type)); ?>">
													<span><?php echo esc_html($type); ?></span>
													<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
												</a>
											</li>
										<?php endforeach; ?>
									</ul>
									<a class="nav-mega__dept-link" href="<?php echo esc_url(mareli_department_url($dept)); ?>">
										Ver <?php echo esc_html(mb_strtolower($dept['name'])); ?>
									</a>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</div>

			<a class="nav-link" href="<?php echo esc_url($shop_url); ?>">Coleção</a>
			<a class="nav-link" href="<?php echo esc_url(add_query_arg('on_sale', '1', $shop_url)); ?>">Ofertas</a>
			<a class="nav-link" href="<?php echo esc_url(add_query_arg('q', 'Materiais', $shop_url)); ?>">Materiais</a>
			<a class="nav-link" href="<?php echo esc_url(home_url('/#essencia')); ?>">Nossa essência</a>
		</nav>

		<div class="header-actions">
			<button type="button" class="icon-btn" data-search-toggle aria-label="<?php esc_attr_e('Abrir busca', 'mareli'); ?>">
				<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
			</button>
			<a class="icon-btn" href="<?php echo esc_url($account_url); ?>" aria-label="<?php esc_attr_e('Entrar na minha conta', 'mareli'); ?>">
				<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
			</a>
			<a class="icon-btn cart-link" href="<?php echo esc_url($cart_url); ?>" data-open-cart aria-label="<?php esc_attr_e('Abrir sacola', 'mareli'); ?>">
				<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>
				<?php mareli_cart_count_badge(); ?>
			</a>
		</div>
	</div>

	<div class="header-search" data-header-search hidden>
		<form class="container-main" action="<?php echo esc_url($shop_url); ?>" method="get" role="search">
			<label>
				<span class="sr-only"><?php esc_html_e('Buscar móveis', 'mareli'); ?></span>
				<input type="search" name="q" placeholder="<?php esc_attr_e('Buscar móvel ou ambiente', 'mareli'); ?>" value="<?php echo esc_attr(isset($_GET['q']) ? sanitize_text_field(wp_unslash((string) $_GET['q'])) : get_search_query()); ?>">
			</label>
		</form>
	</div>

	<nav class="container-main nav-mobile" data-nav-mobile aria-label="<?php esc_attr_e('Menu mobile', 'mareli'); ?>">
		<a href="<?php echo esc_url(home_url('/')); ?>">Início</a>
		<a href="<?php echo esc_url($shop_url); ?>">Coleção</a>
		<a href="<?php echo esc_url(add_query_arg('on_sale', '1', $shop_url)); ?>">Ofertas</a>
		<details class="nav-mobile__cats">
			<summary>
				<span>Departamentos</span>
				<svg class="nav-mobile__chev" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
			</summary>
			<?php foreach ($departments as $dept) : ?>
				<a href="<?php echo esc_url(mareli_department_url($dept)); ?>"><?php echo esc_html($dept['name']); ?></a>
			<?php endforeach; ?>
			<a href="<?php echo esc_url($shop_url); ?>">Ver todos os departamentos</a>
		</details>
		<a href="<?php echo esc_url(add_query_arg('q', 'Materiais', $shop_url)); ?>">Materiais</a>
		<a href="<?php echo esc_url(home_url('/#essencia')); ?>">Nossa essência</a>
		<a href="<?php echo esc_url(home_url('/contato/')); ?>">Contato</a>
		<a href="<?php echo esc_url($account_url); ?>"><?php esc_html_e('Minha conta', 'mareli'); ?></a>
	</nav>
</header>
