<?php
/**
 * قالب نوشته تکی
 *
 * @package Soshiant
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'so-single' ); ?>>
		<header class="so-single__header">
			<div class="so-container">
				<div class="so-single__meta">
					<span><?php echo esc_html( get_the_date() ); ?></span>
					<?php
					$cats = get_the_category();
					if ( $cats ) {
						echo '<span class="so-post-card__cat">' . esc_html( $cats[0]->name ) . '</span>';
					}
					?>
					<span><?php echo esc_html( get_the_author() ); ?></span>
				</div>
				<h1 class="so-single__title"><?php the_title(); ?></h1>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="so-container so-single__thumb">
				<?php the_post_thumbnail( 'full' ); ?>
			</div>
		<?php endif; ?>

		<div class="so-container">
			<div class="so-single__content">
				<?php
				the_content();
				wp_link_pages(
					array(
						'before' => '<div class="so-page-links">',
						'after'  => '</div>',
					)
				);
				?>
			</div>

			<footer class="so-single__footer">
				<?php
				$tags = get_the_tag_list( '', '' );
				if ( $tags ) {
					echo '<div class="so-single__tags">' . wp_kses_post( $tags ) . '</div>';
				}
				?>
				<div class="so-single__nav">
					<?php
					previous_post_link( '<span class="so-single__prev">%link</span>', '← نوشته قبلی' );
					next_post_link( '<span class="so-single__next">%link</span>', 'نوشته بعدی →' );
					?>
				</div>
			</footer>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</article>

	<?php
endwhile;

get_footer();
