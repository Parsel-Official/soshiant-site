<?php
/**
 * نصب خودکار صفحات سوشیانت با المنتور
 * ساخت ۶ صفحه + تصاویر + فرم تماس + منو + تنظیمات کیت رنگ/فونت
 *
 * @package Soshiant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * افزودن منوی مدیریت
 */
function soshiant_import_menu() {
	add_theme_page(
		'نصب صفحات سوشیانت',
		'نصب صفحات سوشیانت',
		'manage_options',
		'soshiant-import',
		'soshiant_import_page_render'
	);
}
add_action( 'admin_menu', 'soshiant_import_menu' );

/**
 * دریافت مشخصات صفحات از فایل‌های spec
 */
function soshiant_get_specs() {
	$dir   = get_template_directory() . '/inc/page-specs';
	$files = glob( $dir . '/*.php' );
	$specs = [];
	foreach ( $files as $file ) {
		$spec = include $file;
		if ( is_array( $spec ) && ! empty( $spec['slug'] ) ) {
			$specs[ $spec['slug'] ] = $spec;
		}
	}
	$ordered_slugs = [ 'home', 'about', 'products', 'achievements', 'articles', 'contact' ];
	$ordered       = [];
	foreach ( $ordered_slugs as $slug ) {
		if ( isset( $specs[ $slug ] ) ) {
			$ordered[ $slug ] = $specs[ $slug ];
		}
	}
	return $ordered;
}

/**
 * جانمایی تصویر قالب در کتابخانه رسانه و بازگشت شناسه و نشانی آن
 */
function soshiant_sideload_image( $filename ) {
	$map = get_option( 'soshiant_media_map', [] );
	if ( isset( $map[ $filename ] ) && ! empty( $map[ $filename ]['id'] ) ) {
		return $map[ $filename ];
	}

	$path = get_template_directory() . '/assets/images/' . $filename;
	if ( ! file_exists( $path ) ) {
		return null;
	}

	$content = file_get_contents( $path ); // phpcs:ignore
	if ( false === $content ) {
		return null;
	}

	$name = 'soshiant-' . preg_replace( '/\.(jpe?g|png|webp)$/i', '', $filename ) . '.' . strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
	$bits = wp_upload_bits( $name, null, $content );
	if ( ! empty( $bits['error'] ) ) {
		return null;
	}

	$filetype = wp_check_filetype( $bits['file'] );
	$att_id   = wp_insert_attachment(
		[
			'post_mime_type' => $filetype['type'],
			'post_title'     => 'سوشیانت — ' . sanitize_file_name( pathinfo( $name, PATHINFO_FILENAME ) ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		],
		$bits['file'],
		0
	);

	if ( is_wp_error( $att_id ) || ! $att_id ) {
		return null;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$meta = wp_generate_attachment_metadata( $att_id, $bits['file'] );
	wp_update_attachment_metadata( $att_id, $meta );
	update_post_meta( $att_id, '_wp_attachment_image_alt', 'تصویر قالب سوشیانت' );

	$map[ $filename ] = [
		'id'  => $att_id,
		'url' => $bits['url'],
	];
	update_option( 'soshiant_media_map', $map );

	return $map[ $filename ];
}

/**
 * جایگزینی توکن‌های {{IMG:}} در داده المنتور
 */
function soshiant_replace_image_tokens( &$data, &$log ) {
	$map = get_option( 'soshiant_media_map', [] );

	preg_match_all( '/\{\{IMG:([^}]+)\}\}/', $data, $m );
	foreach ( array_unique( $m[1] ) as $filename ) {
		$att = soshiant_sideload_image( $filename );
		if ( $att ) {
			$data = str_replace( '{{IMG:' . $filename . '}}', $att['url'], $data );
			// جایگذاری شناسه پیوست کنار URL (برای srcset و مدیریت رسانه)
			$data = str_replace( '"url":"' . $att['url'] . '","id":""', '"url":"' . $att['url'] . '","id":"' . $att['id'] . '"', $data );
			$log[] = 'تصویر «' . $filename . '» در کتابخانه رسانه قرار گرفت.';
		} else {
			$data  = str_replace( '{{IMG:' . $filename . '}}', '', $data );
			$log[] = '⚠ تصویر «' . $filename . '» پیدا نشد (assets/images).';
		}
	}
	unset( $map );
}

/**
 * جایگزینی توکن لینک‌های داخلی {{LINK:slug}}
 */
function soshiant_replace_link_tokens( &$data ) {
	preg_match_all( '/\{\{LINK:([^}]+)\}\}/', $data, $m );
	foreach ( array_unique( $m[1] ) as $slug ) {
		$url = home_url( '/' . $slug . '/' );
		$p   = get_page_by_path( $slug );
		if ( $p instanceof WP_Post ) {
			$url = get_permalink( $p );
		}
		$data = str_replace( '{{LINK:' . $slug . '}}', $url, $data );
	}
}

/**
 * ساخت فرم تماس Contact Form 7 و بازگشت شورت‌کد
 */
function soshiant_ensure_cf7_form( &$log ) {
	if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
		$log[] = '⚠ افزونه Contact Form 7 فعال نیست؛ جای فرم با متن راهنما پر شد.';
		return 'برای فعال‌سازی فرم تماس، افزونه «Contact Form 7» را نصب و فعال کنید، سپس از منوی «نمایش → نصب صفحات سوشیانت» ایمپورت را دوباره اجرا کنید.';
	}

	$existing = get_posts(
		[
			'post_type'      => 'wpcf7_contact_form',
			'title'          => 'فرم تماس سوشیانت',
			'posts_per_page' => 1,
			'post_status'    => 'publish',
		]
	);

	if ( $existing ) {
		$form_id = $existing[0]->ID;
		$log[]   = 'فرم تماس از قبل موجود بود (شناسه ' . $form_id . ').';
	} else {
		$form_body = "<label> نام و نام خانوادگی\n    [text* your-name autocomplete:name placeholder \"نام و نام خانوادگی\"] </label>\n\n<label> ایمیل\n    [email* your-email autocomplete:email placeholder \"you@example.com\"] </label>\n\n<label> شماره تماس\n    [tel your-phone placeholder \"09120000000\"] </label>\n\n<label> موضوع پیام\n    [text your-subject placeholder \"موضوع پیام\"] </label>\n\n<label> متن پیام\n    [textarea* your-message placeholder \"پیام خود را بنویسید…\"] </label>\n\n[submit \"ارسال پیام\"]";

		$form_id = wp_insert_post(
			[
				'post_type'    => 'wpcf7_contact_form',
				'post_status'  => 'publish',
				'post_title'   => 'فرم تماس سوشیانت',
				'post_content' => $form_body,
			]
		);

		if ( is_wp_error( $form_id ) || ! $form_id ) {
			$log[] = '⚠ ساخت فرم تماس ناموفق بود.';
			return '';
		}
		$log[] = 'فرم تماس Contact Form 7 ساخته شد.';
	}

	return '[contact-form-7 id="' . $form_id . '" title="فرم تماس سوشیانت"]';
}

/**
 * تنظیم کیت المنتور (رنگ‌های سراسری و فونت)
 */
function soshiant_setup_kit( &$log ) {
	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}

	$kit_id = get_option( 'elementor_active_kit' );
	if ( ! $kit_id || ! get_post( $kit_id ) ) {
		$kits   = get_posts(
			[
				'post_type'      => 'elementor_kit',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'orderby'        => 'ID',
				'order'          => 'ASC',
			]
		);
		$kit_id = $kits ? $kits[0]->ID : 0;
		if ( ! $kit_id ) {
			$kit_id = wp_insert_post(
				[
					'post_type'   => 'elementor_kit',
					'post_status' => 'publish',
					'post_title'  => 'کیت پیش‌فرض سوشیانت',
				]
			);
		}
		if ( $kit_id && ! is_wp_error( $kit_id ) ) {
			update_option( 'elementor_active_kit', $kit_id );
		}
	}

	if ( ! $kit_id ) {
		$log[] = '⚠ ساخت کیت تنظیمات المنتور ناموفق بود.';
		return;
	}

	$settings = [
		'system_colors' => [
			[ '_id' => 'primary',   'title' => 'اصلی',   'color' => '#0A1F44' ],
			[ '_id' => 'secondary', 'title' => 'ثانویه', 'color' => '#12305E' ],
			[ '_id' => 'text',      'title' => 'متن',    'color' => '#2A3550' ],
			[ '_id' => 'accent',    'title' => 'تأکیدی', 'color' => '#00C2CB' ],
		],
		'custom_colors' => [
			[ '_id' => '0', 'title' => 'سرمه‌ای سوشیانت', 'color' => '#0A1F44' ],
			[ '_id' => '1', 'title' => 'سرمه‌ای تیره',     'color' => '#081833' ],
			[ '_id' => '2', 'title' => 'سایان سوشیانت',    'color' => '#00C2CB' ],
			[ '_id' => '3', 'title' => 'سایان تیره',       'color' => '#00939B' ],
			[ '_id' => '4', 'title' => 'پس‌زمینه روشن',    'color' => '#F4F8FB' ],
			[ '_id' => '5', 'title' => 'متن ثانویه',       'color' => '#5A6B85' ],
		],
		'body_typography_typography'  => 'custom',
		'body_typography_font_family' => 'Vazirmatn',
		'body_typography_font_weight' => '400',
	];

	update_post_meta( $kit_id, '_elementor_data', wp_slash( wp_json_encode( $settings ) ) );
	$log[] = 'رنگ‌های سراسری و فونت وزیرمتن در تنظیمات سایت المنتور ثبت شد.';
}

/**
 * ساخت نوشته‌های نمونه برای نمایش بخش مقالات
 */
function soshiant_ensure_sample_posts( &$log ) {
	$samples = [
		[
			'slug' => 'soshiant-sample-ai-diagnostics',
			'title' => 'هوش مصنوعی و آینده تشخیص پزشکی (نمونه)',
			'img'  => 'post-demo.jpg',
		],
		[
			'slug' => 'soshiant-sample-health-data',
			'title' => 'تحلیل داده‌های سلامت؛ از داده خام تا تصمیم بالینی (نمونه)',
			'img'  => 'prod-5.jpg',
		],
		[
			'slug' => 'soshiant-sample-telemedicine',
			'title' => 'پزشکی از راه دور و پایش هوشمند بیماران (نمونه)',
			'img'  => 'prod-6.jpg',
		],
	];

	$cat = get_cat_ID( 'مقالات سوشیانت' );
	if ( ! $cat ) {
		$term = wp_insert_term( 'مقالات سوشیانت', 'category' );
		$cat  = is_wp_error( $term ) ? 0 : $term['term_id'];
	}

	foreach ( $samples as $s ) {
		if ( get_page_by_path( $s['slug'], OBJECT, 'post' ) ) {
			continue;
		}
		$content = "<p>این یک نوشته نمونه است تا چیدمان صفحه مقالات را ببینید. متن این نوشته را از پیشخوان → نوشته‌ها ویرایش یا حذف کنید و مقاله واقعی خودتان را منتشر کنید.</p>\n<p>متن دوم نمونه برای دیدن طول پاراگراف‌ها؛ می‌توانید از عناوین، تصاویر و نقل‌قول‌ها در نوشته‌های خود استفاده کنید.</p>";
		$post_id = wp_insert_post(
			[
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_name'    => $s['slug'],
				'post_title'   => $s['title'],
				'post_content' => $content,
				'post_category'=> [ $cat ],
			]
		);
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			$att = soshiant_sideload_image( $s['img'] );
			if ( $att ) {
				set_post_thumbnail( $post_id, $att['id'] );
			}
			$log[] = 'نوشته نمونه «' . $s['title'] . '» ساخته شد.';
		}
	}
}

/**
 * ساخت منوی اصلی
 */
function soshiant_ensure_menu( $page_ids, &$log ) {
	$menu_name = 'منوی اصلی سوشیانت';
	$menu      = wp_get_nav_menu_object( $menu_name );

	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
	} else {
		$menu_id = $menu->term_id;
	}

	if ( is_wp_error( $menu_id ) || ! $menu_id ) {
		$log[] = '⚠ ساخت منو ناموفق بود.';
		return;
	}

	$existing_items = wp_get_nav_menu_items( $menu_id );
	if ( ! $existing_items ) {
		$order_map = [ 'home', 'products', 'achievements', 'articles', 'about', 'contact' ];
		$i         = 1;
		foreach ( $order_map as $slug ) {
			if ( empty( $page_ids[ $slug ] ) ) {
				continue;
			}
			wp_update_nav_menu_item(
				$menu_id,
				0,
				[
					'menu-item-title'     => get_the_title( $page_ids[ $slug ] ),
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $page_ids[ $slug ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $i * 10,
				]
			);
			$i++;
		}
		$log[] = 'منوی اصلی با ۶ صفحه ساخته شد.';
	} else {
		$log[] = 'منوی اصلی از قبل موجود بود.';
	}

	$locations        = get_theme_mod( 'nav_menu_locations', [] );
	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * اجرای کامل ایمپورت
 *
 * @return array
 */
function soshiant_run_import() {
	$log = [];

	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return [
			'ok'   => false,
			'log'  => [ '⚠ افزونه Elementor فعال نیست. ابتدا Elementor را نصب و فعال کنید و دوباره تلاش کنید.' ],
			'pages'=> [],
		];
	}

	if ( ! function_exists( 'wp_upload_bits' ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
	}

	$specs    = soshiant_get_specs();
	$page_ids = [];

	foreach ( $specs as $slug => $spec ) {
		/* پیدا کردن یا ساخت صفحه */
		$page = get_page_by_path( $slug );
		if ( $page instanceof WP_Post ) {
			$page_id = $page->ID;
			$status  = 'به‌روزرسانی';
		} else {
			$page_id = wp_insert_post(
				[
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_name'    => $slug,
					'post_title'   => $spec['title'],
					'comment_status' => 'closed',
				]
			);
			$status = 'ساخت';
		}

		if ( is_wp_error( $page_id ) || ! $page_id ) {
			$log[] = '⚠ ساخت صفحه «' . $spec['title'] . '» ناموفق بود.';
			continue;
		}
		$page_ids[ $slug ] = $page_id;

		/* کامپایل مشخصات به داده المنتور */
		$elements = Soshiant_Spec_Compiler::compile( $spec );
		$data     = wp_json_encode( $elements, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );

		/* جایگزینی توکن‌ها */
		soshiant_replace_image_tokens( $data, $log );
		soshiant_replace_link_tokens( $data );
		if ( 'contact' === $slug ) {
			$shortcode = soshiant_ensure_cf7_form( $log );
			if ( $shortcode ) {
				$data = str_replace( '{{CF7_FORM}}', $shortcode, $data );
			} else {
				$data = str_replace( '{{CF7_FORM}}', '', $data );
			}
		}

		/* متای المنتور */
		update_post_meta( $page_id, '_elementor_data', wp_slash( $data ) );
		update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			update_post_meta( $page_id, '_elementor_version', ELEMENTOR_VERSION );
		}
		update_post_meta( $page_id, '_wp_page_template', 'elementor_header_footer' );

		$log[] = 'صفحه «' . $spec['title'] . '» ' . $status . ' شد.';
	}

	/* صفحه نخست */
	if ( isset( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
		$log[] = 'صفحه اصلی به‌عنوان صفحه نخست سایت تنظیم شد.';
	}

	/* منو */
	soshiant_ensure_menu( $page_ids, $log );

	/* کیت رنگ و فونت */
	soshiant_setup_kit( $log );

	/* نوشته‌های نمونه */
	soshiant_ensure_sample_posts( $log );

	/* پاک‌سازی کش المنتور */
	try {
		if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
			$log[] = 'کش CSS المنتور پاک‌سازی شد.';
		}
	} catch ( \Throwable $e ) { // phpcs:ignore
		$log[] = '⚠ پاک‌سازی کش المنتور با خطا مواجه شد (مهم نیست، از «ابزارها → نگهداری» هم می‌توانید انجام دهید).';
	}

	update_option( 'soshiant_imported_at', current_time( 'mysql' ) );

	$editor_links = [];
	foreach ( $page_ids as $slug => $pid ) {
		$editor_links[ $slug ] = [
			'title'  => get_the_title( $pid ),
			'view'   => get_permalink( $pid ),
			'edit'   => admin_url( 'post.php?post=' . $pid . '&action=elementor' ),
		];
	}

	return [ 'ok' => true, 'log' => $log, 'pages' => $editor_links ];
}

/**
 * رندر صفحه مدیریت
 */
function soshiant_import_page_render() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notice = '';
	$pages  = [];
	$log    = [];

	if ( isset( $_POST['soshiant_import'] ) && check_admin_referer( 'soshiant_import_action', 'soshiant_nonce' ) ) {
		$result = soshiant_run_import();
		$notice = $result['ok'] ? 'success' : 'error';
		$log    = $result['log'];
		$pages  = $result['pages'];
	}

	$elementor_ok = class_exists( '\Elementor\Plugin' );
	$cf7_ok       = class_exists( 'WPCF7_ContactForm' );
	$imported     = get_option( 'soshiant_imported_at' );
	?>
	<div class="wrap">
		<h1>نصب صفحات قالب سوشیانت</h1>

		<?php if ( $notice ) : ?>
			<div class="notice notice-<?php echo esc_attr( $notice ); ?> is-dismissible">
				<p><strong>نتیجه ایمپورت:</strong></p>
				<ul style="list-style: disc; padding-inline-start: 22px;">
					<?php foreach ( $log as $line ) : ?>
						<li><?php echo esc_html( $line ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<div class="card" style="max-width: 820px; padding: 6px 20px 16px;">
			<h2>وضعیت پیش‌نیازها</h2>
			<ul style="list-style: disc; padding-inline-start: 22px;">
				<li>
					المنتور: <?php echo $elementor_ok ? '<span style="color:#00a32a;">فعال ✓</span>' : '<span style="color:#d63638;">غیرفعال — نصب و فعال کنید</span>'; ?>
				</li>
				<li>
					Contact Form 7: <?php echo $cf7_ok ? '<span style="color:#00a32a;">فعال ✓</span>' : '<span style="color:#dba617;">غیرفعال — برای فرم تماس لازم است (اختیاری)</span>'; ?>
				</li>
				<li>
					آخرین ایمپورت: <?php echo $imported ? esc_html( $imported ) : 'هنوز انجام نشده'; ?>
				</li>
			</ul>

			<p>این عملیات به‌صورت خودکار این موارد را می‌سازد:</p>
			<ol style="padding-inline-start: 22px;">
				<li>شش صفحه با ساختار کامل المنتور: صفحه اصلی، درباره ما، محصولات، دستاوردها، مقالات، ارتباط با ما</li>
				<li>جایگذاری تصاویر قالب در کتابخانه رسانه و اتصال به باکس‌ها</li>
				<li>فرم تماس Contact Form 7 (در صورت فعال بودن افزونه) و درج آن در صفحه تماس</li>
				<li>منوی اصلی هدر + تنظیم صفحه اصلی به‌عنوان صفحه نخست</li>
				<li>رنگ‌های سراسری و فونت وزیرمتن در تنظیمات سایت المنتور</li>
				<li>سه نوشته نمونه برای نمایش بخش مقالات (قابل حذف)</li>
			</ol>
			<p><em>اجرای مجدد امن است: صفحه‌ها به‌روزرسانی می‌شوند و محتوای جدیدی تکرار نمی‌شود. با این حال اگر صفحه‌ای را با المنتور ویرایش کرده باشید، اجرای مجدد ساختار آن را با نسخه قالب جایگزین می‌کند.</em></p>

			<form method="post">
				<?php wp_nonce_field( 'soshiant_import_action', 'soshiant_nonce' ); ?>
				<p>
					<button type="submit" name="soshiant_import" value="1" class="button button-primary button-hero">
						نصب کامل صفحات
					</button>
				</p>
			</form>
		</div>

		<?php if ( $pages ) : ?>
			<div class="card" style="max-width: 820px; padding: 6px 20px 16px;">
				<h2>ویرایش صفحات با المنتور</h2>
				<table class="widefat striped">
					<thead><tr><th>صفحه</th><th>مشاهده</th><th>ویرایش با المنتور</th></tr></thead>
					<tbody>
					<?php foreach ( $pages as $p ) : ?>
						<tr>
							<td><?php echo esc_html( $p['title'] ); ?></td>
							<td><a href="<?php echo esc_url( $p['view'] ); ?>" target="_blank">مشاهده ↗</a></td>
							<td><a href="<?php echo esc_url( $p['edit'] ); ?>" target="_blank">ویرایش با المنتور ↗</a></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
				<p><strong>راهنما:</strong> در ویرایشگر المنتور، همه تیترها، متن‌ها، تصاویر و رنگ‌ها قابل تغییر هستند. متن‌های داخل باکس‌ها placeholder هستند و باید با محتوای واقعی شرکت جایگزین شوند.</p>
			</div>
		<?php endif; ?>
	</div>
	<?php
}
