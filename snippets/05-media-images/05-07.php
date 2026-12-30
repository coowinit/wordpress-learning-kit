<?php
/**
 * 05-07 · 作者归档与博客详情页：自定义头像和简介.
 *
 * @package PracticalCodeLibrary
 */

// 兼容作者归档页和普通文章详情页.
$author_id = 0;

if ( is_author() ) {
	$author_id = get_queried_object_id();
} elseif ( is_singular( 'post' ) ) {
	$author_id = (int) get_post_field( 'post_author', get_queried_object_id() );
}

// 获取作者信息.
$author_name = $author_id ? get_the_author_meta( 'display_name', $author_id ) : '';
$author_bio  = $author_id ? get_the_author_meta( 'description', $author_id ) : '';

// 作者头像映射（请按实际网站修改）.
$author_avatars = array(
	8  => '/wp-content/uploads/2024/06/kelin.webp',
	12 => '/wp-content/uploads/2024/06/galen.webp',
);
?>

<?php if ( $author_id ) : ?>
<div class="author-profile__avatar">
	<img class="author-avatar"
		src="<?php echo esc_url( home_url( $author_avatars[ $author_id ] ?? '/wp-content/uploads/2024/06/avatar-au.webp' ) ); ?>"
		alt="<?php echo esc_attr( $author_name ); ?>"
		width="110"
		height="110"
		loading="eager"
		decoding="async">
</div>
<?php endif; ?>

<?php if ( $author_bio ) : ?>
<p class="author-profile__bio">
	<?php echo esc_html( $author_bio ); ?>
</p>
<?php endif; ?>
