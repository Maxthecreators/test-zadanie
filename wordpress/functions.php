<?php
if (!defined('ABSPATH')) {
	exit;
}

add_action('wp_enqueue_scripts', 'bk_author_enqueue_styles', 1000);
function bk_author_enqueue_styles() {
	$uri = get_template_directory_uri();
	$ver = '1.0';
	if (is_singular('post') || is_author()) {
		wp_enqueue_style('bk-author-page', $uri . '/assets/css/author.css', array(), $ver);
	}
	if (is_singular('post')) {
		wp_enqueue_style('bk-author-overrides', $uri . '/assets/css/overrides.css', array('bk-author-page'), $ver);
	}
}
add_action('wp_enqueue_scripts', 'bk_author_enqueue_scripts', 1000);
function bk_author_enqueue_scripts() {
	$uri = get_template_directory_uri();
	$ver = '1.0';
	wp_enqueue_script('bk-circle-progress', $uri . '/assets/js/vendor/jquery.circle-progress.js', array('jquery'), '1.2.2', true);
	wp_enqueue_script('bk-rating-circle', $uri . '/assets/js/bk-rating-circle.js', array('jquery', 'bk-circle-progress'), $ver, true);
	wp_enqueue_script('bk-footer-accordion', $uri . '/assets/js/footer-accordion.js', array(), $ver, true);
	wp_enqueue_script('bk-main', $uri . '/assets/js/main.js', array(), $ver, true);
}

function bk_author_fields() {
	return array(
		'author_country' => 'Страна',
		'author_age' => 'Возраст',
		'author_experience' => 'Опыт',
		'author_tags' => 'Теги тематик (через запятую)',
		'author_telegram' => 'Telegram (URL)',
		'author_vk' => 'ВКонтакте (URL)',
		'author_max' => 'MAX (URL)',
		'author_stat_total' => 'Статистика: прогнозов',
		'author_stat_win' => 'Статистика: выигрышей',
		'author_stat_return' => 'Статистика: возвратов',
		'author_stat_lose' => 'Статистика: проигрышей',
		'author_stat_profit' => 'Статистика: прибыль (текст, напр. +38 400 ₽)',
	);
}

function bk_render_author_fields($user) {
	echo '<h2>Данные автора (страница /author/)</h2><table class="form-table">';
	foreach (bk_author_fields() as $key => $label) {
		printf(
			'<tr><th><label for="%1$s">%2$s</label></th><td><input type="text" name="%1$s" id="%1$s" value="%3$s" class="regular-text" /></td></tr>',
			esc_attr($key),
			esc_html($label),
			esc_attr(get_user_meta($user->ID, $key, true))
		);
	}
	echo '</table>';
}
add_action('show_user_profile', 'bk_render_author_fields');
add_action('edit_user_profile', 'bk_render_author_fields');

function bk_save_author_fields($user_id) {
	if (!current_user_can('edit_user', $user_id)) {
		return;
	}
	foreach (array_keys(bk_author_fields()) as $key) {
		if (isset($_POST[$key])) {
			update_user_meta($user_id, $key, sanitize_text_field(wp_unslash($_POST[$key])));
		}
	}
}
add_action('personal_options_update', 'bk_save_author_fields');
add_action('edit_user_profile_update', 'bk_save_author_fields');

function bk_append_author_box($content) {
	if (is_singular('post') && in_the_loop() && is_main_query()) {
		ob_start();
		get_template_part('template-parts/author', 'box');
		$content .= ob_get_clean();
	}
	return $content;
}
add_filter('the_content', 'bk_append_author_box');
