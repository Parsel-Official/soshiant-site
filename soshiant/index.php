<?php
/**
 * قالب اصلی وبلاگ — نمایش کارتی مقالات
 *
 * @package Soshiant
 */

get_header();
?>

<div class="so-archive-hero">
	<div class="so-container">
		<h1 class="so-archive-hero__title">
			<?php
			if ( is_home() && ! is_front_page() ) {
				single_post_title();
			} elseif ( is_archive() ) {
				the_archive_title();
			} elseif ( is_search() ) {
				echo 'نتایج جستجو برای: ' . esc_html( get_search_query() );
			} else {
				echo 'مقالات';
			}
			?>
		</h1>
		<p class="so-archive-hero__sub">هوش مصنوعی در پزشکی — مقالات، اخبار و دانش فنی</p>
	</div>
</div>

<div class="so-container so-archive-wrap">
	<?php if ( have_posts() ) : ?>
		<div class="so-posts-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'so-post-card' ); ?>>
					<a class="so-post-card__thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
						<?php
						if ( has_post_thumbnail() ) {
							the_post_thumbnail( 'soshiant-card' );
						} else {
							echo '<span class="so-post-card__placeholder">مقاله</span>';
						}
						?>
					</a>
					<div class="so-post-card__body">
						<div class="so-post-card__meta">
							<span><?php echo esc_html( get_the_date() ); ?></span>
							<?php
							$cats = get_the_category();
							if ( $cats ) :
								?>
								<span class="so-post-card__cat"><?php echo esc_html( $cats[0]->name ); ?></span>
							<?php endif; ?>
						</div>
						<h2 class="so-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="so-post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
						<a class="so-post-card__more" href="<?php the_permalink(); ?>">ادامه مطلب ←</a>
					</div>
				</article>
				<?php
			endwhile;
			?>
		</div>

		<nav class="so-pagination" aria-label="صفحه‌بندی">
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 2,
					'prev_text' => 'قبلی',
					'next_text' => 'بعدی',
				)
			);
			?>
		</nav>
	<?php else : ?>
		<div class="so-empty">
			<p>هنوز مقاله‌ای منتشر نشده است. اولین مقاله را از <strong>پیشخوان → نوشته‌ها</strong> اضافه کنید.</p>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
