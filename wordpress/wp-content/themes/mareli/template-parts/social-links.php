<?php
/**
 * Ícones de redes sociais (placeholder sem link).
 *
 * @package Mareli
 *
 * @var array $args {
 *   @type string $class Classe extra no wrapper.
 *   @type string $tone  'light'|'dark'
 * }
 */

if (! defined('ABSPATH')) {
	exit;
}

$class = ! empty($args['class']) ? (string) $args['class'] : '';
$tone  = (! empty($args['tone']) && $args['tone'] === 'dark') ? 'dark' : 'light';
$items = [
	[
		'label' => 'Instagram',
		'icon'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>',
	],
	[
		'label' => 'Facebook',
		'icon'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>',
	],
	[
		'label' => 'Pinterest',
		'icon'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7.5c-2.2 0-3.5 1.4-3.5 3.2 0 1.2.5 2.1 1.9 2.1.7 0 1.1-.3 1.4-.8l.4-1.4.5-1.9c.1-.4.3-.6.6-.6.4 0 .7.4.7 1.1 0 1.4-.8 3.4-2.3 4.7-.5.4-.1 1.1.4 1.7l1.7 2.1"/></svg>',
	],
	[
		'label' => 'TikTok',
		'icon'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M14 4v9.2a3.8 3.8 0 1 1-3.2-3.75V13"/><path d="M14 7.2A5.2 5.2 0 0 0 18.5 10"/></svg>',
	],
];
?>
<div class="social-links social-links--<?php echo esc_attr($tone); ?><?php echo $class !== '' ? ' ' . esc_attr($class) : ''; ?>" aria-label="<?php esc_attr_e('Redes sociais', 'mareli'); ?>">
	<?php foreach ($items as $item) : ?>
		<span class="social-links__item" title="<?php echo esc_attr($item['label'] . ' (em breve)'); ?>" aria-label="<?php echo esc_attr($item['label'] . ' (em breve)'); ?>" role="img">
			<?php echo $item['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</span>
	<?php endforeach; ?>
</div>
