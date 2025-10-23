

<?php
/**
 * Post Card
 *
 * Note: Should be called with The Loop
 */

if ( empty( get_the_ID() ) ) {
	return null;
}

$post_permalink = get_the_permalink();
$post_title = get_the_title();
?>

<section id="post-<?php the_ID(); ?>" class="col-lg-4 col-md-6 col-sm-12 pb-4">
	<header>
		<a href="<?php echo esc_url( $post_permalink ); ?>" class="block">
			<figure class="img-container">
				<?php the_post_thumbnail(array( 300, 250 ) ); ?>
			</figure>
		</a>
	</header>
	<div class="post-excerpt my-4">
		<a href="<?php echo esc_url( $post_permalink ); ?>" title="<?php echo esc_html( $post_title ); ?>">
			<?php the_title( '<h3 class="post-card-title">', '</h3>' ); ?>
		</a>
		<div class="mb-4 truncate-4">
			<?php shoyeb_the_excerpt( 300 ); ?>
		</div>
		<a href="<?php echo esc_url( $post_permalink ); ?>" class="btn btn-primary" title="<?php echo esc_html( $post_title ); ?>">
			<?php esc_html_e( 'View More', 'shoyeb' ); ?>
		</a>
	</div>
</section>