<?php
/**
 * 05-02 · 输出特色图并添加 class.
 *
 * @package PracticalCodeLibrary
 */

if ( has_post_thumbnail() ) {
	the_post_thumbnail(
		'product-card',
		array(
			'class'   => 'product-card__image',
			'loading' => 'lazy',
		)
	);
}
