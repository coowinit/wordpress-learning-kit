<?php
/**
 * 03-01 · 标准 Loop 输出文章.
 *
 * @package PracticalCodeLibrary
 */

if ( have_posts() ) : ?>
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class(); ?>>
			<h2><?php the_title(); ?></h2>
			<div><?php the_excerpt(); ?></div>
		</article>
	<?php endwhile; ?>
<?php else : ?>
	<p>暂无内容。</p>
<?php endif; ?>
