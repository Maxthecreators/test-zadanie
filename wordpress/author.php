<?php
if (!defined('ABSPATH')) {
	exit;
}
get_header();
$author = get_queried_object();
$author_id = isset($author->ID) ? (int) $author->ID : (int) get_query_var('author');
$display_name = get_the_author_meta('display_name', $author_id);
$description = get_the_author_meta('description', $author_id);
$country = get_user_meta($author_id, 'author_country', true);
$age = get_user_meta($author_id, 'author_age', true);
$experience = get_user_meta($author_id, 'author_experience', true);
$tags = array_filter(array_map('trim', explode(',', (string) get_user_meta($author_id, 'author_tags', true))));
$telegram = get_user_meta($author_id, 'author_telegram', true);
$vk = get_user_meta($author_id, 'author_vk', true);
$max = get_user_meta($author_id, 'author_max', true);
$stats = array(
	'total' => (int) get_user_meta($author_id, 'author_stat_total', true),
	'win' => (int) get_user_meta($author_id, 'author_stat_win', true),
	'return' => (int) get_user_meta($author_id, 'author_stat_return', true),
	'lose' => (int) get_user_meta($author_id, 'author_stat_lose', true),
	'profit' => get_user_meta($author_id, 'author_stat_profit', true),
);
$max_icon_path = get_template_directory() . '/assets/img/Max_logo_black.svg';
?>

<div class="breadcrumbs">
	<span>
		<span><a href="<?php echo esc_url(home_url('/'));?>"><?php esc_html_e('Главная', 'bk-online');?></a></span>
		<i class="icon-arrow-right"></i>
		<span><a href="#"><?php esc_html_e('Авторы', 'bk-online');?></a></span>
		<i class="icon-arrow-right"></i>
		<span class="breadcrumb_last" aria-current="page"><?php echo esc_html($display_name);?></span>
	</span>
</div>

<div class="content-box author-page">

	<section class="author-hero">
		<div class="author-hero__top">
			<div class="author-hero__avatar">
				<?php echo get_avatar($author_id, 124, '', $display_name);?>
			</div>
			<div class="author-hero__body">
				<span class="author-hero__label">
					<svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
						<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/>
					</svg>
					<?php esc_html_e('Автор', 'bk-online');?>
				</span>
				<h1 class="author-hero__name"><?php echo esc_html($display_name);?></h1>

				<?php if ($telegram || $vk || $max) :?>
					<div class="author-hero__socials">
						<?php if ($telegram) :?>
							<a class="author-hero__social icon-telega" href="<?php echo esc_url($telegram);?>" target="_blank" rel="noopener noreferrer" aria-label="Telegram"></a>
						<?php endif;?>
						<?php if ($vk) :?>
							<a class="author-hero__social icon-vk" href="<?php echo esc_url($vk);?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e('ВКонтакте', 'bk-online');?>"></a>
						<?php endif;?>
						<?php if ($max) :?>
							<a class="author-hero__social author-hero__social--max" href="<?php echo esc_url($max);?>" target="_blank" rel="noopener noreferrer" aria-label="MAX">
								<?php if (file_exists($max_icon_path)) :?>
									<?php echo file_get_contents($max_icon_path); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped?>
								<?php endif;?>
							</a>
						<?php endif;?>
					</div>
				<?php endif;?>

				<?php if ($tags) :?>
					<div class="author-hero__tags">
						<?php foreach ($tags as $tag) :?>
							<a class="tag" href="#"><?php echo esc_html($tag);?></a>
						<?php endforeach;?>
					</div>
				<?php endif;?>

				<?php if ($country || $age || $experience) :?>
					<div class="author-hero__meta">
						<?php if ($country) :?>
							<div class="author-hero__meta-item">
								<span class="author-hero__meta-label"><?php esc_html_e('Страна', 'bk-online');?></span>
								<span class="author-hero__meta-value"><?php echo esc_html($country);?></span>
							</div>
						<?php endif;?>
						<?php if ($age) :?>
							<div class="author-hero__meta-item">
								<span class="author-hero__meta-label"><?php esc_html_e('Возраст', 'bk-online');?></span>
								<span class="author-hero__meta-value"><?php echo esc_html($age);?></span>
							</div>
						<?php endif;?>
						<?php if ($experience) :?>
							<div class="author-hero__meta-item">
								<span class="author-hero__meta-label"><?php esc_html_e('Опыт', 'bk-online');?></span>
								<span class="author-hero__meta-value"><?php echo esc_html($experience);?></span>
							</div>
						<?php endif;?>
					</div>
				<?php endif;?>
			</div>
		</div>

		<?php if ($description) :?>
			<div class="author-hero__about">
				<h2 class="author-hero__about-title"><?php esc_html_e('О себе', 'bk-online');?></h2>
				<p class="author-hero__about-text"><?php echo esc_html($description);?></p>
			</div>
		<?php endif;?>
	</section>

	<section class="author-stats">
		<h2 class="author-page__title"><?php esc_html_e('Статистика', 'bk-online');?></h2>
		<div class="author-stats__grid">
			<div class="stat">
				<div class="stat__value"><?php echo esc_html($stats['total']);?></div>
				<div class="stat__label"><?php esc_html_e('Прогнозов', 'bk-online');?></div>
			</div>
			<div class="stat stat--win">
				<div class="stat__value"><?php echo esc_html($stats['win']);?></div>
				<div class="stat__label"><?php esc_html_e('Выигрышей', 'bk-online');?></div>
			</div>
			<div class="stat stat--return">
				<div class="stat__value"><?php echo esc_html($stats['return']);?></div>
				<div class="stat__label"><?php esc_html_e('Возвратов', 'bk-online');?></div>
			</div>
			<div class="stat stat--lose">
				<div class="stat__value"><?php echo esc_html($stats['lose']);?></div>
				<div class="stat__label"><?php esc_html_e('Проигрышей', 'bk-online');?></div>
			</div>
		</div>
		<?php if ($stats['profit']) :?>
			<div class="author-stats__profit">
				<span class="author-stats__profit-label"><?php esc_html_e('Прибыль по банку за период', 'bk-online');?></span>
				<span class="author-stats__profit-value"><?php echo esc_html($stats['profit']);?></span>
			</div>
		<?php endif;?>
	</section>

	<section class="predictions">
		<h2 class="author-page__title"><?php esc_html_e('Последние прогнозы', 'bk-online');?></h2>
		<div class="predictions__list">
			<?php
			$predictions = new WP_Query(
				array(
					'author' => $author_id,
					'category_name' => 'prognozy',
					'posts_per_page' => 5,
				)
			);
			if ($predictions->have_posts()) :
				while ($predictions->have_posts()) :
					$predictions->the_post();
					$categories = get_the_category();
					$league = $categories ? $categories[0]->name : '';
					?>
					<article class="prediction">
						<div class="prediction__date">
							<?php echo esc_html(get_the_date('j M'));?>
							<span><?php echo esc_html(get_the_date('H:i'));?></span>
						</div>
						<div class="prediction__body">
							<?php if ($league) :?>
								<span class="prediction__league"><?php echo esc_html($league);?></span>
							<?php endif;?>
							<div class="prediction__teams">
								<a href="<?php the_permalink();?>"><?php the_title();?></a>
							</div>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				echo '<p>' . esc_html__('Пока нет прогнозов.', 'bk-online') . '</p>';
			endif;
			?>
		</div>
	</section>

	<section class="articles">
		<h2 class="author-page__title"><?php esc_html_e('Последние статьи', 'bk-online');?></h2>
		<div class="articles__grid">
			<?php
			$articles = new WP_Query(
				array(
					'author' => $author_id,
					'category_name' => 'stati',
					'posts_per_page' => 3,
				)
			);
			if ($articles->have_posts()) :
				while ($articles->have_posts()) :
					$articles->the_post();
					$categories = get_the_category();
					$tag_name = $categories ? $categories[0]->name : '';
					?>
					<article class="article-card">
						<a class="article-card__thumb" href="<?php the_permalink();?>">
							<?php if (has_post_thumbnail()) :?>
								<?php the_post_thumbnail('medium');?>
							<?php endif;?>
							<?php if ($tag_name) :?>
								<span class="article-card__tag"><?php echo esc_html($tag_name);?></span>
							<?php endif;?>
						</a>
						<div class="article-card__content">
							<h3 class="article-card__title">
								<a href="<?php the_permalink();?>"><?php the_title();?></a>
							</h3>
							<p class="article-card__excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 16));?></p>
							<span class="article-card__date"><?php echo esc_html(get_the_date());?></span>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				echo '<p>' . esc_html__('Пока нет статей.', 'bk-online') . '</p>';
			endif;
			?>
		</div>
	</section>

</div>

<?php
get_footer();
