


<?php


$args = [
	'posts_per_page'         => 5,
	'post_type'              => 'post',
	'update_post_meta_cache' => false,
	'update_post_term_cache' => false,
];

$post_query = new \WP_Query( $args );
?>
<div class="demo px-5">
	<?php
	if ( $post_query->have_posts() ) :
		while ( $post_query->have_posts() ) :
			$post_query->the_post();
			?>
			<div class="card">
				<?php
				if ( has_post_thumbnail() ) {

					  the_post_thumbnail( array( 300, 250 ) );

				} else {
					?>
					<img src="https://via.placeholder.com/510x340" class="w-100" alt="Card image cap">
					<?php
				}
				?>
				<div class="card-body">
					<?php the_title( '<h3 class="card-title">', '</h3>' ); ?>
					<?php shoyeb_the_excerpt( 200 ); ?>
					<a href="<?php echo esc_url( get_the_permalink() ); ?>" class="btn btn-primary">
						<?php esc_html_e( 'View More', 'shoyeb' ); ?>
					</a>
				</div>
			</div>
		<?php
		endwhile;
	endif;
	wp_reset_postdata();
	?>
</div>


<div class="demo">

  <div class="slide" style="background:#fef6f6;">
    <p>"Working with this team was a game-changer for our business!"</p>
    <h4>– Sarah Johnson, Creative Studio</h4>
  </div>

  <div class="slide" style="background:#e8f7ff;">
    <p>"They delivered a stunning site that performs beautifully. Highly recommend!"</p>
    <h4>– David Lee, TechFlow</h4>
  </div>
  
  <div class="slide" style="background:#e8ffe5;">
    <p>"Professional, responsive, and incredibly skilled. A 10/10 experience."</p>
    <h4>– Emma Garcia, Marketing Pro</h4>
  </div>

  <div class="slide" style="background:#fff8e6;">
    <p>"Their attention to detail and creativity is unmatched. Loved the results!"</p>
    <h4>– Michael Smith, Startup Hub</h4>
  </div>

  <div class="slide" style="background:#f3e6ff;">
    <p>"A truly outstanding team. Delivered on time and exceeded expectations."</p>
    <h4>– Laura Brown, Digital Works</h4>
  </div>

  <div class="slide" style="background:#e6f8ff;">
    <p>"The website they built transformed our brand online. Highly professional."</p>
    <h4>– James Wilson, TechNova</h4>
  </div>

</div>
