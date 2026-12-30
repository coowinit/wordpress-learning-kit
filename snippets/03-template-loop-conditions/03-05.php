<?php
/**
 * 03-05 · 拆分模板：get_template_part.
 *
 * @package PracticalCodeLibrary
 */

// 加载 template-parts/card-product.php.
get_template_part( 'template-parts/card', 'product' );

// 传递参数，WordPress 5.5+ 支持 args.
get_template_part(
	'template-parts/card',
	'product',
	array(
		'label' => 'Featured',
	)
);
