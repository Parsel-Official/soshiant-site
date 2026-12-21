<?php
/**
 * Soshiant Spec Compiler
 * تبدیل «مشخصات صفحات» به ساختار JSON المنتور (سازگار با المنتور رایگان)
 *
 * توکن‌های پشتیبانی‌شده که در مرحله ایمپورت جایگزین می‌شوند:
 *   {{IMG:name.jpg}}  →  فایل داخل assets/images قالب
 *   {{LINK:slug}}     →  پیوند یکتای صفحه ساخته‌شده
 *   {{CF7_FORM}}      →  شورت‌کد فرم تماس (Contact Form 7)
 *
 * @package Soshiant
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

final class Soshiant_Spec_Compiler {

        const C_NAVY      = '#0A1F44';
        const C_NAVY_2    = '#081833';
        const C_NAVY_SOFT = '#12305E';
        const C_CYAN      = '#00C2CB';
        const C_CYAN_DARK = '#00939B';
        const C_TEXT      = '#2A3550';
        const C_MUTED     = '#5A6B85';
        const C_BG_SOFT   = '#F4F8FB';
        const C_DARK_TEXT = '#D9E4F5';
        const C_DARK_MUTE = '#B9C6DC';
        const C_FONT      = 'Vazirmatn';

        /** @var int شمارنده تولید شناسه یکتا */
        private static $n = 0;

        /**
         * کامپایل کل مشخصات یک صفحه به آرایه المان‌های المنتور
         *
         * @param array $spec مشخصات صفحه.
         * @return array
         */
        public static function compile( array $spec ): array {
                self::$n = 0;
                $elements = [];

                foreach ( $spec['sections'] as $s ) {
                        switch ( $s['type'] ) {
                                case 'hero':
                                        $elements[] = self::sec_hero( $s );
                                        break;
                                case 'hero_inner':
                                        $elements[] = self::sec_hero_inner( $s );
                                        break;
                                case 'counters':
                                        $elements[] = self::sec_counters( $s );
                                        break;
                                case 'split':
                                        $elements[] = self::sec_split( $s );
                                        break;
                                case 'cards':
                                        foreach ( self::sec_cards( $s ) as $el ) {
                                                $elements[] = $el;
                                        }
                                        break;
                                case 'posts':
                                        foreach ( self::sec_posts( $s ) as $el ) {
                                                $elements[] = $el;
                                        }
                                        break;
                                case 'cta':
                                        $elements[] = self::sec_cta( $s );
                                        break;
                                case 'form':
                                        $elements[] = self::sec_form( $s );
                                        break;
                                case 'map':
                                        $elements[] = self::sec_map( $s );
                                        break;
                        }
                }

                return $elements;
        }

        /* ---------------------------------------------------------------------
         * سازنده‌های پایه
         * ------------------------------------------------------------------- */

        private static function id(): string {
                self::$n++;
                return 's' . str_pad( dechex( 4096 + self::$n * 173 ), 6, '0', STR_PAD_LEFT );
        }

        private static function px( $size ): array {
                return [ 'unit' => 'px', 'size' => $size, 'sizes' => [] ];
        }

        private static function pad( $t, $r, $b, $l ): array {
                return [ 'unit' => 'px', 'top' => (string) $t, 'right' => (string) $r, 'bottom' => (string) $b, 'left' => (string) $l, 'isLinked' => false ];
        }

        private static function radius( $v ): array {
                return [ 'unit' => 'px', 'top' => (string) $v, 'right' => (string) $v, 'bottom' => (string) $v, 'left' => (string) $v, 'isLinked' => true ];
        }

        private static function shadow( $y = 8, $blur = 28, $a = 0.08 ): array {
                return [ 'horizontal' => 0, 'vertical' => $y, 'blur' => $blur, 'spread' => 0, 'color' => 'rgba(10,31,68,' . $a . ')' ];
        }

        private static function card_style( array &$settings ): void {
                $settings['background_background']        = 'classic';
                $settings['background_color']             = '#FFFFFF';
                $settings['border_radius']                = self::radius( 16 );
                $settings['box_shadow_box_shadow_type']   = 'yes';
                $settings['box_shadow_box_shadow']        = self::shadow();
                $settings['css_classes']                  = 'sosh-card';
        }

        /* ---------------------------------------------------------------------
         * ویجت‌ها
         * ------------------------------------------------------------------- */

        private static function widget( string $type, array $settings ): array {
                return [
                        'id'         => self::id(),
                        'elType'     => 'widget',
                        'settings'   => $settings,
                        'elements'   => [],
                        'widgetType' => $type,
                ];
        }

        private static function typo( array &$settings, string $prefix, $fs = null, $weight = null, $lh = null ): void {
                $settings[ $prefix . '_typography' ] = 'custom';
                $settings[ $prefix . '_font_family' ] = self::C_FONT;
                if ( null !== $fs ) {
                        $settings[ $prefix . '_font_size' ] = self::px( $fs );
                }
                if ( null !== $weight ) {
                        $settings[ $prefix . '_font_weight' ] = $weight;
                }
                if ( null !== $lh ) {
                        $settings[ $prefix . '_line_height' ] = [ 'unit' => 'em', 'size' => $lh ];
                }
        }

        /**
         * ویجت عنوان
         *
         * @param string $title متن.
         * @param array  $o     گزینه‌ها: size,align,color,fs,tablet,mobile,weight,ls.
         */
        private static function w_heading( string $title, array $o = [] ): array {
                $s = [
                        'title'       => $title,
                        'header_size' => $o['size'] ?? 'h2',
                        'align'       => $o['align'] ?? 'center',
                        'title_color' => $o['color'] ?? self::C_NAVY,
                ];
                self::typo( $s, 'typography', $o['fs'] ?? 36, $o['weight'] ?? '700', $o['lh'] ?? 1.45 );
                if ( isset( $o['ls'] ) ) {
                        $s['typography_letter_spacing'] = [ 'unit' => 'px', 'size' => $o['ls'] ];
                }
                if ( isset( $o['tablet'] ) ) {
                        $s['typography_font_size_tablet'] = self::px( $o['tablet'] );
                }
                if ( isset( $o['mobile'] ) ) {
                        $s['typography_font_size_mobile'] = self::px( $o['mobile'] );
                }
                return self::widget( 'heading', $s );
        }

        private static function w_text( string $txt, array $o = [] ): array {
                $s = [
                        'editor'      => '<p>' . $txt . '</p>',
                        'text_color'  => $o['color'] ?? self::C_MUTED,
                        'align'       => $o['align'] ?? 'center',
                ];
                self::typo( $s, 'typography', $o['fs'] ?? 16, $o['weight'] ?? '400', 1.9 );
                if ( ! empty( $o['mw'] ) ) {
                        $s['css_classes'] = 'so-text-max';
                        $s['_inline_size'] = null;
                }
                return self::widget( 'text-editor', $s );
        }

        private static function w_btn( string $text, string $slug, string $variant = 'primary', string $align = 'center' ): array {
                $s = [
                        'text'  => $text,
                        'link'  => [ 'url' => '{{LINK:' . $slug . '}}', 'is_external' => '', 'nofollow' => '' ],
                        'align' => $align,
                ];
                self::typo( $s, 'typography', 15, '700', 1.6 );
                if ( 'primary' === $variant ) {
                        $s['button_text_color']            = '#062033';
                        $s['background_color']             = self::C_CYAN;
                        $s['hover_color']                  = '#FFFFFF';
                        $s['button_background_hover_color'] = self::C_CYAN_DARK;
                        $s['button_hover_border_color']    = self::C_CYAN_DARK;
                        $s['border_width']                 = self::pad( 2, 2, 2, 2 );
                        $s['border_color']                 = self::C_CYAN;
                } elseif ( 'outline' === $variant ) {
                        $s['button_text_color']            = self::C_NAVY;
                        $s['background_color']             = 'rgba(10,31,68,0)';
                        $s['hover_color']                  = '#FFFFFF';
                        $s['button_background_hover_color'] = self::C_NAVY;
                        $s['button_hover_border_color']    = self::C_NAVY;
                        $s['border_width']                 = self::pad( 2, 2, 2, 2 );
                        $s['border_color']                 = 'rgba(10,31,68,0.35)';
                } else {
                        $s['button_text_color']            = '#FFFFFF';
                        $s['background_color']             = 'rgba(255,255,255,0.08)';
                        $s['hover_color']                  = self::C_CYAN;
                        $s['button_background_hover_color'] = 'rgba(255,255,255,0.14)';
                        $s['button_hover_border_color']    = self::C_CYAN;
                        $s['border_width']                 = self::pad( 2, 2, 2, 2 );
                        $s['border_color']                 = 'rgba(255,255,255,0.45)';
                }
                $s['border_radius'] = self::radius( 12 );
                $s['text_padding']  = self::pad( 14, 32, 14, 32 );
                return self::widget( 'button', $s );
        }

        private static function w_icon_box( string $icon, string $title, string $desc, array $o = [] ): array {
                $s = [
                        'selected_icon'    => [ 'value' => $icon, 'library' => 'fa-solid' ],
                        'title_text'       => $title,
                        'description_text' => $desc,
                        'position'         => $o['position'] ?? 'top',
                        'text_align'       => $o['align'] ?? 'center',
                        'primary_color'    => $o['icon_color'] ?? self::C_CYAN,
                        'title_color'      => $o['title_color'] ?? self::C_NAVY,
                        'description_color' => $o['desc_color'] ?? self::C_MUTED,
                        'icon_size'        => self::px( $o['icon_size'] ?? 38 ),
                        'icon_space'       => self::px( 16 ),
                        'title_space'      => self::px( 8 ),
                        'description_space' => self::px( 6 ),
                ];
                if ( ! empty( $o['link'] ) ) {
                        $s['link'] = [ 'url' => $o['link'], 'is_external' => '', 'nofollow' => '' ];
                }
                self::typo( $s, 'title_typography', $o['title_fs'] ?? 18, '700', 1.5 );
                self::typo( $s, 'description_typography', $o['desc_fs'] ?? 14.5, '400', 1.9 );
                return self::widget( 'icon-box', $s );
        }

        private static function w_image_box( string $img, string $title, string $desc, array $o = [] ): array {
                $s = [
                        'image'             => [ 'url' => '{{IMG:' . $img . '}}', 'id' => '' ],
                        'image_size'        => 'full',
                        'title_text'        => $title,
                        'description_text'  => $desc,
                        'position'          => 'top',
                        'text_align'        => $o['align'] ?? 'center',
                        'title_color'       => self::C_NAVY,
                        'description_color' => self::C_MUTED,
                        'image_width'       => [ 'unit' => '%', 'size' => 100 ],
                        'image_space'       => self::px( 16 ),
                        'image_border_radius' => [ 'unit' => 'px', 'top' => '10', 'right' => '10', 'bottom' => '10', 'left' => '10', 'isLinked' => true ],
                ];
                if ( ! empty( $o['link'] ) ) {
                        $s['link'] = [ 'url' => $o['link'], 'is_external' => '', 'nofollow' => '' ];
                }
                self::typo( $s, 'title_typography', 18, '700', 1.5 );
                self::typo( $s, 'description_typography', 14.5, '400', 1.9 );
                return self::widget( 'image-box', $s );
        }

        private static function w_counter( $end, string $suffix, string $title ): array {
                $s = [
                        'starting_number' => 0,
                        'ending_number'   => $end,
                        'suffix'          => $suffix,
                        'title'           => $title,
                        'number_color'    => self::C_CYAN,
                        'title_color'     => self::C_NAVY,
                        'duration'        => 1800,
                ];
                self::typo( $s, 'number_typography', 46, '700', 1.2 );
                self::typo( $s, 'title_typography', 15, '500', 1.6 );
                return self::widget( 'counter', $s );
        }

        private static function w_icon_list( array $items, array $o = [] ): array {
                $list = [];
                foreach ( $items as $txt ) {
                        $list[] = [
                                'text'          => $txt,
                                'selected_icon' => [ 'value' => $o['icon'] ?? 'fas fa-check-circle', 'library' => 'fa-solid' ],
                                'link'          => [ 'url' => '', 'is_external' => '', 'nofollow' => '' ],
                                '_id'           => self::id(),
                        ];
                }
                $s = [
                        'icon_list'      => $list,
                        'icon_color'     => $o['icon_color'] ?? self::C_CYAN,
                        'text_color'     => $o['text_color'] ?? self::C_TEXT,
                        'space_between'  => self::px( 12 ),
                        'icon_size'      => self::px( 16 ),
                        'layout'         => 'vertical',
                ];
                self::typo( $s, 'text_typography', 15, '400', 1.8 );
                return self::widget( 'icon-list', $s );
        }

        private static function w_img( string $img, array $o = [] ): array {
                return self::widget(
                        'image',
                        [
                                'image'      => [ 'url' => '{{IMG:' . $img . '}}', 'id' => '' ],
                                'image_size' => 'full',
                                'align'      => $o['align'] ?? 'center',
                                'css_classes' => $o['class'] ?? '',
                        ]
                );
        }

        private static function w_posts( array $o = [] ): array {
                return self::widget(
                        'posts',
                        [
                                'columns'         => (string) ( $o['cols'] ?? 3 ),
                                'columns_tablet'  => '2',
                                'columns_mobile'  => '1',
                                'posts_per_page'  => (string) ( $o['per_page'] ?? 3 ),
                                'offset'          => (string) ( $o['offset'] ?? 0 ),
                                'format'          => '',
                                'orderby'         => 'date',
                                'order'           => 'desc',
                                'show_image'      => 'yes',
                                'image_position'  => 'top',
                                'image_size'      => 'full',
                                'show_title'      => 'yes',
                                'title_size'      => 'h3',
                                'show_meta'       => 'yes',
                                'meta_separator'  => '•',
                                'show_excerpt'    => 'yes',
                                'excerpt_length'  => 20,
                                'show_read_more'  => 'yes',
                                'read_more_text'  => 'ادامه مطلب',
                                'pagination'      => '',
                                'css_classes'     => 'so-ele-posts',
                        ]
                );
        }

        private static function w_shortcode( string $code ): array {
                return self::widget(
                        'shortcode',
                        [
                                'shortcode'   => $code,
                                'css_classes' => 'so-cf7-wrap',
                        ]
                );
        }

        private static function w_gmaps( string $address, $height = 380 ): array {
                return self::widget(
                        'google_maps',
                        [
                                'address' => $address,
                                'zoom'    => [ 'unit' => 'px', 'size' => 13 ],
                                'height'  => [ 'unit' => 'px', 'size' => $height ],
                        ]
                );
        }

        private static function w_spacer( $size ): array {
                return self::widget( 'spacer', [ 'space' => self::px( $size ) ] );
        }

        /* ---------------------------------------------------------------------
         * سازنده‌های چیدمان
         * ------------------------------------------------------------------- */

        private static function col( $size, array $widgets, array $extra = [] ): array {
                return [
                        'id'       => self::id(),
                        'elType'   => 'column',
                        'settings' => array_merge( [ '_column_size' => $size, '_inline_size' => null ], $extra ),
                        'elements' => $widgets,
                        'isInner'  => false,
                ];
        }

        private static function section( array $columns, array $extra = [] ): array {
                $defaults = [
                        'layout'  => 'boxed',
                        'gap'     => 'wide',
                        'structure' => count( $columns ) . '0',
                        'padding' => self::pad( 80, 20, 80, 20 ),
                ];
                if ( isset( $extra['padding_tablet'] ) ) {
                        $defaults['padding_tablet'] = $extra['padding_tablet'];
                        unset( $extra['padding_tablet'] );
                } else {
                        $defaults['padding_tablet'] = self::pad( 60, 15, 60, 15 );
                }
                if ( isset( $extra['padding_mobile'] ) ) {
                        $defaults['padding_mobile'] = $extra['padding_mobile'];
                        unset( $extra['padding_mobile'] );
                } else {
                        $defaults['padding_mobile'] = self::pad( 44, 15, 44, 15 );
                }
                return [
                        'id'       => self::id(),
                        'elType'   => 'section',
                        'settings' => array_merge( $defaults, $extra ),
                        'elements' => $columns,
                        'isInner'  => false,
                ];
        }

        /** سکشن داخلی برای ردیف دکمه‌ها */
        private static function inner_row( array $columns ): array {
                return [
                        'id'       => self::id(),
                        'elType'   => 'section',
                        'settings' => [ 'layout' => 'boxed', 'gap' => 'default', 'structure' => count( $columns ) . '0', 'padding' => self::pad( 8, 0, 8, 0 ) ],
                        'elements' => $columns,
                        'isInner'  => true,
                ];
        }

        private static function card_col( $size, array $widgets, array $pad ): array {
                $extra = [
                        'background_background'      => 'classic',
                        'background_color'           => '#FFFFFF',
                        'border_radius'              => self::radius( 16 ),
                        'box_shadow_box_shadow_type' => 'yes',
                        'box_shadow_box_shadow'      => self::shadow(),
                        'padding'                    => $pad,
                        'padding_tablet'             => self::pad( 22, 18, 22, 18 ),
                        'css_classes'                => 'sosh-card',
                ];
                return self::col( $size, $widgets, $extra );
        }

        /** سرتیتر استاندارد سکشن (کیکر + عنوان + زیرعنوان) */
        private static function intro( string $kicker, string $title, ?string $sub = null, bool $dark = false ): array {
                $w = [];
                if ( $kicker ) {
                        $w[] = self::w_heading(
                                $kicker,
                                [ 'size' => 'h6', 'color' => self::C_CYAN, 'fs' => 15, 'weight' => '700', 'ls' => 0.5 ]
                        );
                }
                $w[] = self::w_heading(
                        $title,
                        [
                                'size'   => 'h2',
                                'color'  => $dark ? '#FFFFFF' : self::C_NAVY,
                                'fs'     => 36,
                                'tablet' => 30,
                                'mobile' => 25,
                        ]
                );
                if ( $sub ) {
                        $w[] = self::w_text( $sub, [ 'color' => $dark ? self::C_DARK_MUTE : self::C_MUTED, 'fs' => 16, 'mw' => 720 ] );
                }
                return $w;
        }

        /* ---------------------------------------------------------------------
         * سکشن‌ها
         * ------------------------------------------------------------------- */

        private static function sec_hero( array $s ): array {
                $col_w = [];

                if ( ! empty( $s['kicker'] ) ) {
                        $col_w[] = self::w_heading( $s['kicker'], [ 'size' => 'h6', 'color' => self::C_CYAN, 'fs' => 16, 'weight' => '700', 'ls' => 1 ] );
                }
                $col_w[] = self::w_heading( $s['title'], [ 'size' => 'h1', 'color' => '#FFFFFF', 'fs' => 48, 'tablet' => 36, 'mobile' => 29, 'lh' => 1.4 ] );
                if ( ! empty( $s['text'] ) ) {
                        $col_w[] = self::w_text( $s['text'], [ 'color' => self::C_DARK_TEXT, 'fs' => 17, 'mw' => 660 ] );
                }

                $btns = $s['buttons'] ?? [];
                if ( $btns ) {
                        $btn_cols   = [];
                        $btn_size   = (int) floor( 100 / count( $btns ) );
                        foreach ( $btns as $i => $b ) {
                                $variant    = 0 === $i ? 'primary' : 'ghost';
                                $btn_cols[] = self::col( $btn_size, [ self::w_btn( $b[0], $b[1], $variant ) ] );
                        }
                        $col_w[] = self::inner_row( $btn_cols );
                }

                $settings = [
                        'padding'                    => self::pad( 130, 20, 150, 20 ),
                        'padding_tablet'             => self::pad( 90, 15, 100, 15 ),
                        'padding_mobile'             => self::pad( 70, 15, 80, 15 ),
                        'background_background'      => 'classic',
                        'background_color'           => self::C_NAVY,
                        'background_image'           => [ 'url' => '{{IMG:' . ( $s['img'] ?? 'hero.jpg' ) . '}}', 'id' => '' ],
                        'background_position'        => 'center center',
                        'background_size'            => 'cover',
                        'background_overlay_background' => 'gradient',
                        'background_overlay_color'   => 'rgba(8,24,51,0.74)',
                        'background_overlay_color_b' => 'rgba(10,31,68,0.5)',
                        'background_overlay_gradient_angle' => [ 'unit' => 'deg', 'size' => 180 ],
                ];

                return self::section( [ self::col( 100, $col_w ) ], $settings );
        }

        private static function sec_hero_inner( array $s ): array {
                $w = [ self::w_heading( $s['title'], [ 'size' => 'h1', 'color' => '#FFFFFF', 'fs' => 40, 'tablet' => 32, 'mobile' => 26 ] ) ];
                if ( ! empty( $s['sub'] ) ) {
                        $w[] = self::w_text( $s['sub'], [ 'color' => self::C_DARK_MUTE, 'fs' => 16 ] );
                }
                return self::section(
                        [ self::col( 100, $w ) ],
                        [
                                'padding'       => self::pad( 78, 20, 72, 20 ),
                                'padding_mobile' => self::pad( 56, 15, 52, 15 ),
                                'background_background' => 'gradient',
                                'background_color' => self::C_NAVY,
                                'background_color_b' => self::C_NAVY_SOFT,
                                'background_gradient_type' => 'linear',
                                'background_gradient_angle' => [ 'unit' => 'deg', 'size' => 135 ],
                        ]
                );
        }

        private static function sec_counters( array $s ): array {
                $cols = [];
                $size = (int) floor( 100 / max( 1, count( $s['items'] ) ) );
                foreach ( $s['items'] as $item ) {
                        $w = [
                                self::w_counter( $item[0], $item[1], $item[2] ),
                        ];
                        $cols[] = self::card_col( $size, $w, self::pad( 30, 16, 30, 16 ) );
                }
                return self::section(
                        $cols,
                        [
                                'padding'       => self::pad( 60, 20, 60, 20 ),
                                'padding_mobile' => self::pad( 36, 15, 36, 15 ),
                                'gap'           => 'wide',
                                'background_background' => 'classic',
                                'background_color' => self::C_BG_SOFT,
                                'margin'        => self::pad( 0, 0, 0, 0 ),
                        ]
                );
        }

        private static function sec_split( array $s ): array {
                $bg = ( $s['bg'] ?? 'white' ) . '';
                $settings = [];
                if ( 'soft' === $bg ) {
                        $settings['background_background'] = 'classic';
                        $settings['background_color'] = self::C_BG_SOFT;
                }

                /* ستون متن */
                $w = [];
                if ( ! empty( $s['kicker'] ) ) {
                        $w[] = self::w_heading( $s['kicker'], [ 'size' => 'h6', 'align' => 'right', 'color' => self::C_CYAN, 'fs' => 15, 'weight' => '700', 'ls' => 0.5 ] );
                }
                $w[] = self::w_heading( $s['title'], [ 'size' => 'h2', 'align' => 'right', 'fs' => 34, 'tablet' => 28, 'mobile' => 24 ] );
                foreach ( ( $s['paras'] ?? [] ) as $p ) {
                        $w[] = self::w_text( $p, [ 'align' => 'right', 'fs' => 16 ] );
                }
                if ( ! empty( $s['list'] ) ) {
                        $w[] = self::w_spacer( 6 );
                        $w[] = self::w_icon_list( $s['list'] );
                }
                if ( ! empty( $s['button'] ) ) {
                        $w[] = self::w_spacer( 14 );
                        $w[] = self::w_btn( $s['button'][0], $s['button'][1], 'primary', 'right' );
                }

                /* ستون تصویر */
                $img_w = [ self::w_img( $s['img'], [ 'class' => 'so-rounded-img' ] ) ];

                $cols = [
                        self::col( 50, $w ),
                        self::col( 50, $img_w, [ 'padding' => self::pad( 10, 10, 10, 10 ) ] ),
                ];

                return self::section( $cols, $settings );
        }

        private static function sec_cards( array $s ): array {
                $bg = $s['bg'] ?? 'white';
                $settings = [];
                if ( 'soft' === $bg ) {
                        $settings['background_background'] = 'classic';
                        $settings['background_color'] = self::C_BG_SOFT;
                }

                /* سکشن ۱: سرتیتر */
                $out = [];
                $out[] = self::section(
                        [ self::col( 100, self::intro( $s['kicker'] ?? '', $s['title'], $s['sub'] ?? null ) ) ],
                        array_merge( $settings, [ 'padding' => self::pad( 80, 20, 30, 20 ), 'padding_mobile' => self::pad( 44, 15, 20, 15 ) ] )
                );

                /* سکشن ۲: گرید کارت‌ها */
                $cols  = [];
                $count = count( $s['items'] );
                $size  = (int) floor( 100 / max( 1, ( $s['cols'] ?? $count ) ) );

                foreach ( $s['items'] as $item ) {
                        if ( 'image' === ( $s['widget'] ?? 'icon' ) ) {
                                $w = [
                                        self::w_image_box(
                                                $item['img'],
                                                $item['title'],
                                                $item['desc'],
                                                [ 'link' => $item['link'] ?? '' ]
                                        ),
                                ];
                                $pad = self::pad( 14, 14, 26, 14 );
                        } else {
                                $w = [
                                        self::w_icon_box(
                                                $item['icon'],
                                                $item['title'],
                                                $item['desc'],
                                                [ 'link' => $item['link'] ?? '' ]
                                        ),
                                ];
                                $pad = self::pad( 30, 22, 30, 22 );
                        }
                        $cols[] = self::card_col( $size, $w, $pad );
                }

                $grid_extra = array_merge( $settings, [ 'padding' => self::pad( 10, 20, 80, 20 ), 'padding_mobile' => self::pad( 8, 15, 44, 15 ) ] );
                $out[] = self::section( $cols, $grid_extra );

                /* دکمه پایانی (اختیاری) */
                if ( ! empty( $s['button'] ) ) {
                        $out[] = self::section(
                                [ self::col( 100, [ self::w_btn( $s['button'][0], $s['button'][1], 'outline' ) ] ) ],
                                [ 'padding' => self::pad( 0, 20, 80, 20 ), 'padding_mobile' => self::pad( 0, 15, 44, 15 ), 'gap' => 'no' ]
                        );
                }

                return $out;
        }

        private static function sec_posts( array $s ): array {
                $out = [];

                $out[] = self::section(
                        [ self::col( 100, self::intro( $s['kicker'] ?? '', $s['title'], $s['sub'] ?? null ) ) ],
                        [ 'padding' => self::pad( 80, 20, 30, 20 ), 'padding_mobile' => self::pad( 44, 15, 20, 15 ) ]
                );

                $w = [ self::w_posts( [ 'cols' => $s['cols'] ?? 3, 'per_page' => $s['per_page'] ?? 3, 'offset' => $s['offset'] ?? 0 ] ) ];
                if ( ! empty( $s['button'] ) ) {
                        $w[] = self::w_spacer( 26 );
                        $w[] = self::w_btn( $s['button'][0], $s['button'][1], 'outline' );
                }

                $out[] = self::section( [ self::col( 100, $w ) ], [ 'padding' => self::pad( 10, 20, 80, 20 ), 'padding_mobile' => self::pad( 8, 15, 44, 15 ) ] );

                return $out;
        }

        private static function sec_cta( array $s ): array {
                $w = [];
                $w[] = self::w_heading( $s['title'], [ 'size' => 'h2', 'color' => '#FFFFFF', 'fs' => 34, 'tablet' => 28, 'mobile' => 24 ] );
                if ( ! empty( $s['text'] ) ) {
                        $w[] = self::w_text( $s['text'], [ 'color' => self::C_DARK_MUTE, 'fs' => 16, 'mw' => 660 ] );
                }
                $w[] = self::w_spacer( 10 );

                $btn_cols = [];
                $btn_list = $s['buttons'] ?? [ [ 'ارتباط با ما', 'contact' ] ];
                $btn_size = (int) floor( 100 / max( 1, count( $btn_list ) ) );
                foreach ( $btn_list as $i => $b ) {
                        $variant    = 0 === $i ? 'primary' : 'ghost';
                        $btn_cols[] = self::col( $btn_size, [ self::w_btn( $b[0], $b[1], $variant ) ] );
                }
                $w[] = self::inner_row( $btn_cols );

                return self::section(
                        [ self::col( 100, $w ) ],
                        [
                                'padding'       => self::pad( 84, 20, 84, 20 ),
                                'padding_mobile' => self::pad( 54, 15, 54, 15 ),
                                'background_background' => 'gradient',
                                'background_color' => self::C_NAVY,
                                'background_color_b' => self::C_NAVY_SOFT,
                                'background_gradient_type' => 'linear',
                                'background_gradient_angle' => [ 'unit' => 'deg', 'size' => 135 ],
                        ]
                );
        }

        private static function sec_form( array $s ): array {
                $w = [];
                if ( ! empty( $s['kicker'] ) ) {
                        $w[] = self::w_heading( $s['kicker'], [ 'size' => 'h6', 'align' => 'right', 'color' => self::C_CYAN, 'fs' => 15, 'weight' => '700', 'ls' => 0.5 ] );
                }
                $w[] = self::w_heading( $s['title'], [ 'size' => 'h2', 'align' => 'right', 'fs' => 32, 'tablet' => 27, 'mobile' => 23 ] );
                if ( ! empty( $s['text'] ) ) {
                        $w[] = self::w_text( $s['text'], [ 'align' => 'right' ] );
                }
                if ( ! empty( $s['list'] ) ) {
                        $w[] = self::w_spacer( 8 );
                        $w[] = self::w_icon_list( $s['list'] );
                }

                $code_w = [ self::w_shortcode( '{{CF7_FORM}}' ) ];

                $cols = [
                        self::col( 42, $w ),
                        self::col( 58, $code_w, [
                                'background_background'      => 'classic',
                                'background_color'           => '#FFFFFF',
                                'border_radius'              => self::radius( 18 ),
                                'box_shadow_box_shadow_type' => 'yes',
                                'box_shadow_box_shadow'      => self::shadow( 10, 36, 0.1 ),
                                'padding'                    => self::pad( 30, 28, 30, 28 ),
                        ] ),
                ];

                $settings = [];
                if ( 'soft' === ( $s['bg'] ?? 'soft' ) ) {
                        $settings['background_background'] = 'classic';
                        $settings['background_color'] = self::C_BG_SOFT;
                }

                return self::section( $cols, $settings );
        }

        private static function sec_map( array $s ): array {
                return self::section(
                        [ self::col( 100, [ self::w_gmaps( $s['address'] ?? 'تهران، ایران', $s['height'] ?? 380 ) ] ) ],
                        [ 'padding' => self::pad( 0, 20, 0, 20 ), 'gap' => 'no' ]
                );
        }
}
