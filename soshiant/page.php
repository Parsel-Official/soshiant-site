<?php
/**
 * قالب صفحه — سازگار کامل با المنتور (بدون محدودکننده عرض)
 *
 * @package Soshiant
 */

get_header();

while ( have_posts() ) :
	the_post();
	the_content();
endwhile;

get_footer();
