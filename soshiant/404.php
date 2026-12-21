<?php
/**
 * صفحه ۴۰۴
 *
 * @package Soshiant
 */

get_header();
?>

<div class="so-404">
	<div class="so-container">
		<div class="so-404__code">۴۰۴</div>
		<h1 class="so-404__title">صفحه مورد نظر پیدا نشد</h1>
		<p class="so-404__text">آدرس وارد شده اشتباه است یا این صفحه حذف شده است. از لینک‌های زیر استفاده کنید:</p>
		<div class="so-404__actions">
			<a class="so-btn so-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">صفحه اصلی</a>
			<a class="so-btn so-btn--ghost" href="<?php echo esc_url( soshiant_page_url( 'contact' ) ); ?>">ارتباط با ما</a>
		</div>
	</div>
</div>

<?php
get_footer();
