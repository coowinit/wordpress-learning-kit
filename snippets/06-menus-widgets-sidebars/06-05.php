<?php
/**
 * 06-05 · 模板中输出小工具区域.
 *
 * @package PracticalCodeLibrary
 */

if ( is_active_sidebar( 'footer-1' ) ) : ?>
	<div class="footer-widgets">
		<?php dynamic_sidebar( 'footer-1' ); ?>
	</div>
<?php endif; ?>
