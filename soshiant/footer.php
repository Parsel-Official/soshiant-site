<?php
/**
 * فوتر قالب سوشیانت
 *
 * @package Soshiant
 */

$so_about  = soshiant_get_contact( 'footer_about', 'شرکت منجیان کارآفرین سوشیانت — توسعه‌دهنده راهکارهای هوش مصنوعی در حوزه پزشکی و سلامت.' );
$so_phone  = soshiant_get_contact( 'phone', '۰۲۱-۰۰۰۰۰۰۰۰' );
$so_email  = soshiant_get_contact( 'email', 'info@soshiant.ir' );
$so_addr   = soshiant_get_contact( 'address', 'آدرس دفتر مرکزی را اینجا بنویسید' );
$so_hours  = soshiant_get_contact( 'hours', 'شنبه تا چهارشنبه، ۹ صبح تا ۵ عصر' );
?>
</main><!-- #so-content -->

<footer class="so-footer">
        <div class="so-container">
                <div class="so-footer__grid">

                        <div class="so-footer__col so-footer__brand">
                                <?php
                                $so_logo_id = get_theme_mod( 'custom_logo' );
                                if ( $so_logo_id ) {
                                        echo wp_get_attachment_image( $so_logo_id, 'full', false, array( 'class' => 'so-footer__logo' ) );
                                } else {
                                        ?>
                                        <div class="so-footer__brandname">
                                                <span class="so-brand__mark so-brand__mark--footer" aria-hidden="true">
                                                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21C7 17 2 13.5 2 8.8 2 5.6 4.4 3.5 7.2 3.5c1.9 0 3.6 1 4.8 2.7 1.2-1.7 2.9-2.7 4.8-2.7C19.6 3.5 22 5.6 22 8.8c0 4.7-5 8.2-10 12.2z" fill="#00C2CB" opacity=".9"/><path d="M9 12h6M12 9v6" stroke="#0A1F44" stroke-width="2" stroke-linecap="round"/></svg>
                                                </span>
                                                <div>
                                                        <strong><?php bloginfo( 'name' ); ?></strong>
                                                        <small>هوش مصنوعی در پزشکی</small>
                                                </div>
                                        </div>
                                        <?php
                                }
                                ?>
                                <p class="so-footer__about"><?php echo esc_html( $so_about ); ?></p>
                                <div class="so-footer__social">
                                        <?php
                                        $so_lk = soshiant_get_contact( 'linkedin', '' );
                                        $so_ig = soshiant_get_contact( 'instagram', '' );
                                        $so_tg = soshiant_get_contact( 'telegram', '' );
                                        if ( $so_lk ) :
                                                ?><a href="<?php echo esc_url( $so_lk ); ?>" target="_blank" rel="noopener" aria-label="لینکدین">LinkedIn</a><?php endif;
                                        if ( $so_ig ) :
                                                ?><a href="<?php echo esc_url( $so_ig ); ?>" target="_blank" rel="noopener" aria-label="اینستاگرام">Instagram</a><?php endif;
                                        if ( $so_tg ) :
                                                ?><a href="<?php echo esc_url( $so_tg ); ?>" target="_blank" rel="noopener" aria-label="تلگرام">Telegram</a><?php endif;
                                        ?>
                                </div>
                        </div>

                        <div class="so-footer__col">
                                <h3 class="so-footer__title">دسترسی سریع</h3>
                                <?php
                                wp_nav_menu(
                                        array(
                                                'theme_location' => 'footer',
                                                'menu_class'     => 'so-footer__links',
                                                'container'      => false,
                                                'depth'          => 1,
                                                'fallback_cb'    => 'soshiant_footer_menu_fallback',
                                        )
                                );
                                ?>
                        </div>

                        <div class="so-footer__col">
                                <h3 class="so-footer__title">خدمات ما</h3>
                                <ul class="so-footer__links">
                                        <li><a href="<?php echo esc_url( soshiant_page_url( 'products' ) ); ?>">تشخیص تصویری هوشمند</a></li>
                                        <li><a href="<?php echo esc_url( soshiant_page_url( 'products' ) ); ?>">پزشکی از راه دور</a></li>
                                        <li><a href="<?php echo esc_url( soshiant_page_url( 'products' ) ); ?>">تحلیل داده‌های سلامت</a></li>
                                        <li><a href="<?php echo esc_url( soshiant_page_url( 'products' ) ); ?>">پایش هوشمند بیمار</a></li>
                                </ul>
                        </div>

                        <div class="so-footer__col">
                                <h3 class="so-footer__title">ارتباط با ما</h3>
                                <ul class="so-footer__contact">
                                        <li><?php echo esc_html( $so_addr ); ?></li>
                                        <li><span dir="ltr"><?php echo esc_html( $so_phone ); ?></span></li>
                                        <li><span dir="ltr"><?php echo esc_html( $so_email ); ?></span></li>
                                        <li><?php echo esc_html( $so_hours ); ?></li>
                                </ul>
                        </div>

                </div>
        </div>
        <div class="so-footer__bottom">
                <div class="so-container so-footer__bottom-inner">
                        <span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> — تمامی حقوق محفوظ است.</span>
                        <span class="so-footer__madeby">طراحی و توسعه: استودیو پارسل</span>
                </div>
        </div>
</footer>

<?php
/**
 * منوی فالت فوتر
 */
function soshiant_footer_menu_fallback( $args ) {
        $pages = array(
                array( 'home', 'صفحه اصلی' ),
                array( 'products', 'محصولات' ),
                array( 'achievements', 'دستاوردها' ),
                array( 'articles', 'مقالات' ),
                array( 'about', 'درباره ما' ),
                array( 'contact', 'ارتباط با ما' ),
        );
        echo '<ul class="' . esc_attr( $args['menu_class'] ?? 'so-footer__links' ) . '">';
        foreach ( $pages as $page ) {
                echo '<li><a href="' . esc_url( soshiant_page_url( $page[0] ) ) . '">' . esc_html( $page[1] ) . '</a></li>';
        }
        echo '</ul>';
}
?>

<?php wp_footer(); ?>
</body>
</html>
