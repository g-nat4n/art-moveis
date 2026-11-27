<?php
/**
 * Footer — visual Art Moveis.
 *
 * @package Mareli
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
	exit;
}

$page_links = [
	['Início', home_url('/')],
	['Coleção', home_url('/produtos/')],
	['Contato', home_url('/contato/')],
	['Sacola', function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/carrinho/')],
];

$categories = [];
if (function_exists('mareli_catalog_facets')) {
	$categories = mareli_catalog_facets()['categories'];
}

$wa_url     = function_exists('mareli_whatsapp_url') ? mareli_whatsapp_url() : 'https://wa.me/5541991710412';
$instagram  = 'https://www.instagram.com/';
$logo_url   = MARELI_THEME_URI . '/assets/img/brand/logo-footer.png';
?>
<footer class="site-footer">
	<div class="container-main footer-grid">
		<div class="footer-brand">
			<a class="site-brand site-brand--light" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Art Moveis, página inicial">
				<img class="site-brand__logo" src="<?php echo esc_url($logo_url); ?>" alt="Art Moveis" width="220" height="220" loading="lazy" decoding="async">
			</a>
			<p class="phrase">O essencial é se sentir em casa.</p>
			<span class="footer-rule" aria-hidden="true"></span>
		</div>

		<div>
			<p class="footer-heading">Encontre seu espaço</p>
			<nav class="footer-nav" aria-label="<?php esc_attr_e('Ambientes do rodapé', 'mareli'); ?>">
				<?php if (! $categories) : ?>
					<span class="footer-muted">Em breve</span>
				<?php else : ?>
					<?php foreach (array_slice($categories, 0, 6) as $cat) : ?>
						<a href="<?php echo esc_url(add_query_arg('category', $cat['slug'], home_url('/produtos/'))); ?>">
							<?php echo esc_html($cat['name']); ?>
						</a>
					<?php endforeach; ?>
					<a href="<?php echo esc_url(home_url('/produtos/')); ?>">Toda a coleção</a>
				<?php endif; ?>
			</nav>
		</div>

		<div>
			<p class="footer-heading">Por aqui</p>
			<nav class="footer-nav" aria-label="<?php esc_attr_e('Páginas do rodapé', 'mareli'); ?>">
				<?php foreach ($page_links as [$label, $url]) : ?>
					<a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
				<?php endforeach; ?>
				<a href="<?php echo esc_url(home_url('/#essencia')); ?>">Nossa essência</a>
			</nav>
		</div>

		<div>
			<p class="footer-heading">Uma casa com a sua história.</p>
			<p class="footer-service">Explore texturas, formas e novas maneiras de habitar. Fale conosco pelo WhatsApp.</p>
			<div class="footer-contact-list">
				<a href="<?php echo esc_url($wa_url); ?>" target="_blank" rel="noopener noreferrer">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
					WhatsApp (41) 99171-0412
				</a>
			</div>
			<?php get_template_part('template-parts/social-links', null, ['class' => 'footer-social', 'tone' => 'light']); ?>
		</div>
	</div>

	<div class="container-main footer-bottom">
		<p>© <?php echo esc_html(wp_date('Y')); ?> ART MOVEIS ·
			<a href="<?php echo esc_url(home_url('/privacidade/')); ?>">Privacidade</a> ·
			<a href="<?php echo esc_url(home_url('/termos/')); ?>">Termos</a>
		</p>
		<p class="center footer-credit">
			<span>Site construído por</span>
			<a href="https://grupocostabr.com.br/" target="_blank" rel="noopener noreferrer">Grupo Costa Brasil</a>
		</p>
		<p class="right"><a href="#topo">Voltar ao topo ↑</a></p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
