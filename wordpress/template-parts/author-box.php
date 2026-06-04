<?php
if (!defined('ABSPATH')) {
	exit;
}
$author_id = get_the_author_meta('ID');
$author_name = get_the_author_meta('display_name', $author_id);
$author_url = get_author_posts_url($author_id);
?>
<div class="author-box">
	<a class="author-box__avatar" href="<?php echo esc_url($author_url);?>">
		<?php echo get_avatar($author_id, 80, '', $author_name);?>
	</a>
	<div class="author-box__body">
		<div class="author-box__person">
			<h3 class="author-box__name"><?php echo esc_html($author_name);?></h3>
			<span class="author-box__verify" aria-label="<?php esc_attr_e('Верифицированный автор', 'bk-online');?>"></span>
			<span class="author-box__label"><?php esc_html_e('Автор', 'bk-online');?></span>
		</div>
	</div>
	<a class="btn-red author-box__link" href="<?php echo esc_url($author_url);?>">
		<?php esc_html_e('Страница автора', 'bk-online');?>
	</a>
</div>
