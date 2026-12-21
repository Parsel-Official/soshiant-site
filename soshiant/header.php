<?php
/**
 * هدر قالب سوشیانت
 *
 * @package Soshiant
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#so-content">رفتن به محتوای اصلی</a>

<?php
$so_phone   = soshiant_get_contact( 'phone', '۰۲۱-۰۰۰۰۰۰۰۰' );
$so_email   = soshiant_get_contact( 'email', 'info@soshiant.ir' );
$so_lk      = soshiant_get_contact( 'linkedin', '' );
$so_ig      = soshiant_get_contact( 'instagram', '' );
$so_tg      = soshiant_get_contact( 'telegram', '' );
$so_contact = soshiant_page_url( 'contact' );
?>

<header id="so-header" class="so-header">

	<?php if ( $so_phone || $so_email || $so_lk || $so_ig || $so_tg ) : ?>
	<div class="so-topbar">
		<div class="so-container so-topbar__inner">
			<div class="so-topbar__contact">
				<?php if ( $so_phone ) : ?>
					<span class="so-topbar__item"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/></svg><span dir="ltr"><?php echo esc_html( $so_phone ); ?></span></span>
				<?php endif; ?>
				<?php if ( $so_email ) : ?>
					<span class="so-topbar__item"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg><span dir="ltr"><?php echo esc_html( $so_email ); ?></span></span>
				<?php endif; ?>
			</div>
			<div class="so-topbar__social">
				<?php if ( $so_lk ) : ?><a href="<?php echo esc_url( $so_lk ); ?>" target="_blank" rel="noopener" aria-label="لینکدین"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14M8.3 18.4v-7.4H5.7v7.4h2.6M7 9.9a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3m11.3 8.5v-4.1c0-2.2-1.2-3.2-2.8-3.2-1.3 0-1.9.7-2.2 1.2v-1h-2.6v7.1h2.6v-4c0-1.1.2-2.1 1.5-2.1s1.3 1.2 1.3 2.2v3.9h2.2z"/></svg></a><?php endif; ?>
				<?php if ( $so_ig ) : ?><a href="<?php echo esc_url( $so_ig ); ?>" target="_blank" rel="noopener" aria-label="اینستاگرام"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7.8 2h8.4A5.8 5.8 0 0 1 22 7.8v8.4A5.8 5.8 0 0 1 16.2 22H7.8A5.8 5.8 0 0 1 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8A3.6 3.6 0 0 0 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6A3.6 3.6 0 0 0 16.4 4H7.6m9.7 1.5a1.3 1.3 0 0 1 1.3 1.3 1.3 1.3 0 0 1-1.3 1.3 1.3 1.3 0 0 1-1.3-1.3 1.3 1.3 0 0 1 1.3-1.3M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/></svg></a><?php endif; ?>
				<?php if ( $so_tg ) : ?><a href="<?php echo esc_url( $so_tg ); ?>" target="_blank" rel="noopener" aria-label="تلگرام"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 4.6 18.8 19c-.2 1-.9 1.2-1.8.8l-4.9-3.6-2.3 2.3c-.3.3-.5.5-.9.5l.3-4.9 9.1-8.2c.4-.3-.1-.5-.6-.2L5.6 12.7l-4.8-1.5c-1-.3-1-1 .2-1.5L20.4 3.4c.8-.3 1.5.2 1.5 1.2z"/></svg></a><?php endif; ?>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<div class="so-navbar" id="so-navbar">
		<div class="so-container so-navbar__inner">
			<div class="so-brand">
				<?php
				if ( has_custom_logo() ) {
					the_custom_logo();
				} else {
					?>
					<a class="so-brand__link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<span class="so-brand__mark" aria-hidden="true">
							<svg width="30" height="30" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21C7 17 2 13.5 2 8.8 2 5.6 4.4 3.5 7.2 3.5c1.9 0 3.6 1 4.8 2.7 1.2-1.7 2.9-2.7 4.8-2.7C19.6 3.5 22 5.6 22 8.8c0 4.7-5 8.2-10 12.2z" fill="#00C2CB" opacity=".9"/><path d="M9 12h6M12 9v6" stroke="#0A1F44" stroke-width="2" stroke-linecap="round"/></svg>
						</span>
						<span class="so-brand__text">
							<strong><?php bloginfo( 'name' ); ?></strong>
							<small>هوش مصنوعی در پزشکی</small>
						</span>
					</a>
					<?php
				}
				?>
			</div>

			<nav class="so-nav" aria-label="منوی اصلی">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'so-primary-menu',
						'container'      => false,
						'depth'          => 2,
						'fallback_cb'    => 'soshiant_primary_menu_fallback',
					)
				);
				?>
			</nav>

			<div class="so-navbar__actions">
				<a href="<?php echo esc_url( $so_contact ); ?>" class="so-btn so-btn--primary so-navbar__cta">ارتباط با ما</a>
				<button class="so-burger" id="so-burger" aria-expanded="false" aria-controls="so-mobile-menu" aria-label="باز و بسته کردن منو">
					<span></span><span></span><span></span>
				</button>
			</div>
		</div>
	</div>

	<div class="so-mobile-menu" id="so-mobile-menu" hidden>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'menu_class'     => 'so-mobile-menu__list',
				'container'      => false,
				'depth'          => 1,
				'fallback_cb'    => 'soshiant_primary_menu_fallback',
			)
		);
		?>
		<a href="<?php echo esc_url( $so_contact ); ?>" class="so-btn so-btn--primary so-mobile-menu__cta">ارتباط با ما</a>
	</div>
</header>

<main id="so-content" class="so-main">

<?php
/**
 * منوی پیش‌فرض پیش از ساخت منو در وردپرس
 */
function soshiant_primary_menu_fallback( $args ) {
	$pages = array(
		array( 'home', 'صفحه اصلی' ),
		array( 'products', 'محصولات' ),
		array( 'achievements', 'دستاوردها' ),
		array( 'articles', 'مقالات' ),
		array( 'about', 'درباره ما' ),
		array( 'contact', 'ارتباط با ما' ),
	);
	echo '<ul class="' . esc_attr( $args['menu_class'] ?? 'so-nav__list' ) . '">';
	foreach ( $pages as $page ) {
		echo '<li><a href="' . esc_url( soshiant_page_url( $page[0] ) ) . '">' . esc_html( $page[1] ) . '</a></li>';
	}
	echo '</ul>';
}
