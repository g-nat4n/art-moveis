<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
	exit;
}

$defs = mareli_home_section_defs();
$sections = mareli_home_sections_get();
$current = isset($_GET['secao']) ? sanitize_title(wp_unslash((string) $_GET['secao'])) : 'promocoes';
if (! isset($defs[$current])) {
	$current = 'promocoes';
}
$q = isset($_GET['q']) ? sanitize_text_field(wp_unslash((string) $_GET['q'])) : '';
$products = mareli_atelier_list_products();
$selected_ids = $sections[$current] ?? [];

$on = [];
$off = [];
foreach ($products as $product) {
	$name = mb_strtolower($product->get_name());
	if ($q !== '' && ! str_contains($name, mb_strtolower($q))) {
		continue;
	}
	if (in_array($product->get_id(), $selected_ids, true)) {
		$on[] = $product;
	} else {
		$off[] = $product;
	}
}

$on_sorted = [];
foreach ($selected_ids as $sid) {
	foreach ($on as $p) {
		if ($p->get_id() === $sid) {
			$on_sorted[] = $p;
			break;
		}
	}
}
$on = $on_sorted ?: $on;

$action_url = admin_url('admin-post.php');
$base_url = Mareli_Core_Atelier::url('secoes');
?>
<p class="eyebrow">Home</p>
<h1 class="display" style="margin-top:0.5rem;font-size:2.4rem;">Seções da home</h1>
<p class="atelier-lead">
	1) Escolha a seção (Promoções, Novidades…).
	2) Na coluna da direita, clique em <strong>Adicionar</strong>.
	3) Use ↑ ↓ para ordenar e Remover para tirar.
</p>

<nav class="atelier-chips atelier-section-tabs" aria-label="Filtrar seção da home">
	<?php foreach ($defs as $key => $def) : ?>
		<a
			class="atelier-chip<?php echo $key === $current ? ' is-active' : ''; ?>"
			href="<?php echo esc_url(add_query_arg(['secao' => $key], $base_url)); ?>"
		>
			<?php echo esc_html($def['label']); ?>
			<span class="atelier-chip__count"><?php echo esc_html((string) count($sections[$key] ?? [])); ?></span>
		</a>
	<?php endforeach; ?>
</nav>

<section class="atelier-section">
	<div class="atelier-head">
		<div>
			<h2><?php echo esc_html($defs[$current]['label']); ?></h2>
			<p class="atelier-muted" style="margin-top:0.35rem;"><?php echo esc_html($defs[$current]['blurb']); ?></p>
			<p class="atelier-muted" style="margin-top:0.35rem;">
				<?php echo esc_html(count($selected_ids) . ' na home · ' . count($off) . ' disponíveis para adicionar'); ?>
			</p>
		</div>
		<form method="get" action="<?php echo esc_url($base_url); ?>" class="atelier-filter-form">
			<input type="hidden" name="secao" value="<?php echo esc_attr($current); ?>">
			<label class="sr-only" for="atelier-home-q">Buscar peça para adicionar</label>
			<input id="atelier-home-q" type="search" name="q" value="<?php echo esc_attr($q); ?>" placeholder="Buscar peça para adicionar…">
			<button class="atelier-btn" type="submit">Buscar</button>
			<?php if ($q !== '') : ?>
				<a class="atelier-mini" href="<?php echo esc_url(add_query_arg(['secao' => $current], $base_url)); ?>">Limpar</a>
			<?php endif; ?>
		</form>
	</div>

	<div class="atelier-home-split">
		<div class="atelier-home-col">
			<div class="atelier-home-col__head">
				<h3>Nesta seção</h3>
				<span><?php echo esc_html((string) count($on)); ?></span>
			</div>
			<?php if (! $on) : ?>
				<div class="atelier-empty">
					<p>Ainda vazia. Adicione peças na coluna ao lado.</p>
					<p class="atelier-muted">Enquanto estiver vazia, a home usa a seleção automática.</p>
				</div>
			<?php else : ?>
				<ul class="atelier-home-list">
					<?php foreach ($on as $index => $product) :
						$id = $product->get_id();
						$img = $product->get_image_id() ? wp_get_attachment_image_url($product->get_image_id(), 'thumbnail') : '';
						?>
						<li class="atelier-home-row">
							<span class="atelier-home-row__pos">#<?php echo esc_html((string) ($index + 1)); ?></span>
							<?php if ($img) : ?>
								<img class="atelier-home-row__img" src="<?php echo esc_url($img); ?>" alt="">
							<?php else : ?>
								<span class="atelier-home-row__ph" aria-hidden="true"></span>
							<?php endif; ?>
							<div class="atelier-home-row__body">
								<strong><?php echo esc_html($product->get_name()); ?></strong>
								<span><?php echo esc_html(mareli_atelier_format_brl((float) $product->get_price())); ?></span>
							</div>
							<div class="atelier-home-row__actions">
								<?php if ($index > 0) : ?>
									<form method="post" action="<?php echo esc_url($action_url); ?>">
										<?php mareli_atelier_nonce_field(); ?>
										<input type="hidden" name="action" value="mareli_atelier_home_section">
										<input type="hidden" name="section" value="<?php echo esc_attr($current); ?>">
										<input type="hidden" name="product_id" value="<?php echo esc_attr((string) $id); ?>">
										<input type="hidden" name="op" value="up">
										<input type="hidden" name="q" value="<?php echo esc_attr($q); ?>">
										<button class="atelier-mini" type="submit" title="Subir">↑</button>
									</form>
								<?php endif; ?>
								<?php if ($index < count($on) - 1) : ?>
									<form method="post" action="<?php echo esc_url($action_url); ?>">
										<?php mareli_atelier_nonce_field(); ?>
										<input type="hidden" name="action" value="mareli_atelier_home_section">
										<input type="hidden" name="section" value="<?php echo esc_attr($current); ?>">
										<input type="hidden" name="product_id" value="<?php echo esc_attr((string) $id); ?>">
										<input type="hidden" name="op" value="down">
										<input type="hidden" name="q" value="<?php echo esc_attr($q); ?>">
										<button class="atelier-mini" type="submit" title="Descer">↓</button>
									</form>
								<?php endif; ?>
								<form method="post" action="<?php echo esc_url($action_url); ?>">
									<?php mareli_atelier_nonce_field(); ?>
									<input type="hidden" name="action" value="mareli_atelier_home_section">
									<input type="hidden" name="section" value="<?php echo esc_attr($current); ?>">
									<input type="hidden" name="product_id" value="<?php echo esc_attr((string) $id); ?>">
									<input type="hidden" name="op" value="remove">
									<input type="hidden" name="q" value="<?php echo esc_attr($q); ?>">
									<button class="atelier-mini atelier-mini--danger" type="submit">Remover</button>
								</form>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<div class="atelier-home-col atelier-home-col--add" id="adicionar">
			<div class="atelier-home-col__head">
				<h3>Adicionar peças</h3>
				<span><?php echo esc_html((string) count($off)); ?></span>
			</div>
			<?php if (! $off) : ?>
				<div class="atelier-empty">
					<p><?php echo $q !== '' ? 'Nenhuma peça com esse nome.' : 'Todas as peças já estão nesta seção.'; ?></p>
				</div>
			<?php else : ?>
				<ul class="atelier-home-list">
					<?php foreach ($off as $product) :
						$id = $product->get_id();
						$img = $product->get_image_id() ? wp_get_attachment_image_url($product->get_image_id(), 'thumbnail') : '';
						?>
						<li class="atelier-home-row">
							<?php if ($img) : ?>
								<img class="atelier-home-row__img" src="<?php echo esc_url($img); ?>" alt="">
							<?php else : ?>
								<span class="atelier-home-row__ph" aria-hidden="true"></span>
							<?php endif; ?>
							<div class="atelier-home-row__body">
								<strong><?php echo esc_html($product->get_name()); ?></strong>
								<span><?php echo esc_html(mareli_atelier_format_brl((float) $product->get_price())); ?></span>
							</div>
							<form method="post" action="<?php echo esc_url($action_url); ?>">
								<?php mareli_atelier_nonce_field(); ?>
								<input type="hidden" name="action" value="mareli_atelier_home_section">
								<input type="hidden" name="section" value="<?php echo esc_attr($current); ?>">
								<input type="hidden" name="product_id" value="<?php echo esc_attr((string) $id); ?>">
								<input type="hidden" name="op" value="add">
								<input type="hidden" name="q" value="<?php echo esc_attr($q); ?>">
								<button class="atelier-btn atelier-btn--add" type="submit">+ Adicionar</button>
							</form>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</section>
