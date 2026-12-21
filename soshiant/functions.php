<?php
/**
 * Soshiant Theme — functions.php
 * قالب شرکت منجیان کارآفرین سوشیانت (هوش مصنوعی در پزشکی)
 *
 * @package Soshiant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SOSHIANT_VERSION', '1.0.0' );

/**
 * راه‌اندازی امکانات قالب
 */
function soshiant_setup() {
	load_theme_textdomain( 'soshiant', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => 'منوی اصلی (هدر)',
			'footer'  => 'منوی فوتر',
		)
	);

	add_image_size( 'soshiant-card', 760, 480, true );
}
add_action( 'after_setup_theme', 'soshiant_setup' );

/**
 * عرض محتوا
 */
function soshiant_content_width() {
	$GLOBALS['content_width'] = 1200;
}
add_action( 'after_setup_theme', 'soshiant_content_width', 0 );

/**
 * بارگذاری استایل‌ها و اسکریپت‌ها
 */
function soshiant_scripts() {
	wp_enqueue_style(
		'soshiant-theme',
		get_template_directory_uri() . '/assets/css/theme.css',
		array(),
		(string) filemtime( get_template_directory() . '/assets/css/theme.css' )
	);

	wp_enqueue_script(
		'soshiant-theme',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		(string) filemtime( get_template_directory() . '/assets/js/theme.js' ),
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'soshiant_scripts' );

/**
 * خواندن تنظیمات تماس و شبکه‌های اجتماعی از Customizer
 */
function soshiant_get_contact( $key, $default = '' ) {
	return get_theme_mod( 'soshiant_' . $key, $default );
}

/**
 * URL یک صفحه بر اساس اسلاگ (برای لینک‌های هدر/فوتر)
 */
function soshiant_page_url( $slug, $fallback = '#' ) {
	$page = get_page_by_path( $slug );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}
	$url = home_url( '/' . $slug . '/' );
	return $url;
}

/**
 * Customizer: اطلاعات تماس و متن فوتر
 */
function soshiant_customize_register( WP_Customize_Manager $wp_customize ) {
	$wp_customize->add_section(
		'soshiant_contact_info',
		array(
			'title'    => 'اطلاعات تماس سوشیانت',
			'priority' => 30,
		)
	);

	$fields = array(
		'phone'    => array( 'label' => 'شماره تلفن', 'default' => '۰۲۱-۰۰۰۰۰۰۰۰' ),
		'email'    => array( 'label' => 'ایمیل', 'default' => 'info@soshiant.ir' ),
		'address'  => array( 'label' => 'آدرس دفتر', 'default' => 'آدرس دفتر مرکزی را اینجا بنویسید' ),
		'hours'    => array( 'label' => 'ساعات کاری', 'default' => 'شنبه تا چهارشنبه، ۹ صبح تا ۵ عصر' ),
		'linkedin' => array( 'label' => 'لینک لینکدین', 'default' => '' ),
		'instagram'=> array( 'label' => 'لینک اینستاگرام', 'default' => '' ),
		'telegram' => array( 'label' => 'لینک تلگرام', 'default' => '' ),
		'footer_about' => array( 'label' => 'متن معرفی فوتر', 'default' => 'شرکت منجیان کارآفرین سوشیانت — توسعه‌دهنده راهکارهای هوش مصنوعی در حوزه پزشکی و سلامت.', 'type' => 'textarea' ),
	);

	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			'soshiant_' . $key,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => 'textarea' === ( $field['type'] ?? '' ) ? 'sanitize_textarea_field' : 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'soshiant_' . $key,
			array(
				'label'   => $field['label'],
				'section' => 'soshiant_contact_info',
				'type'    => $field['type'] ?? 'text',
			)
		);
	}
}
add_action( 'customize_register', 'soshiant_customize_register' );

/**
 * کلاس‌های بدنه
 */
function soshiant_body_classes( $classes ) {
	$classes[] = 'soshiant-theme';
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}
	return $classes;
}
add_filter( 'body_class', 'soshiant_body_classes' );

/**
 * پیام پشتیبانی المنتور در پیشخوان
 */
function soshiant_admin_notice() {
	if ( class_exists( '\Elementor\Plugin' ) ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && ( 'themes' === $screen->id || 'dashboard' === $screen->id ) ) {
		echo '<div class="notice notice-warning is-dismissible"><p><strong>قالب سوشیانت:</strong> برای ویرایش صفحات با صفحه‌ساز، افزونه <a href="' . esc_url( admin_url( 'plugin-install.php?s=elementor&tab=search&type=term' ) ) . '">المنتور</a> و برای فرم تماس افزونه <a href="' . esc_url( admin_url( 'plugin-install.php?s=contact+form+7&tab=search&type=term' ) ) . '">Contact Form 7</a> را نصب و فعال کنید.</p></div>';
	}
}
add_action( 'admin_notices', 'soshiant_admin_notice' );

/**
 * بارگذاری ماژول‌های قالب
 */
require get_template_directory() . '/inc/class-spec-compiler.php';
require get_template_directory() . '/inc/demo-import.php';
