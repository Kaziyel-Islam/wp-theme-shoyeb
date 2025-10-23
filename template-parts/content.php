<?php 

?>



<article id="post-<?php the_ID(); ?>" <?php post_class('sh-post-wrapper'); ?>>
	<?php
	get_template_part( 'template-parts/components/blog/entry-header' );
	get_template_part( 'template-parts/components/blog/entry-meta' );
	get_template_part( 'template-parts/components/blog/entry-content' );
	get_template_part( 'template-parts/components/blog/entry-footer' );
	?>
</article>

