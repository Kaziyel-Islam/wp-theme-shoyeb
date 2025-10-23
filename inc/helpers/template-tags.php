


<?php 



function shoyeb_the_excerpt( $trim_character_count = 0 ) { 
    $post_ID = get_the_ID();

    if ( ! $post_ID ) {
        return;
    }

    // If post has a manual excerpt or no trim length defined, just print the excerpt
    if ( has_excerpt( $post_ID ) || 0 === (int) $trim_character_count ) {
        the_excerpt();
        return;
    }

    // Get the raw excerpt and trim it safely
    $excerpt = wp_strip_all_tags( get_the_excerpt( $post_ID ) );
    $excerpt = mb_substr( $excerpt, 0, $trim_character_count );
    
    if ( strlen( $excerpt ) >= $trim_character_count ) {
        $excerpt .= ' [...]';
    }

    echo esc_html( $excerpt );
}



function shoyeb_excerpt_more( $more = '' ) {

	if ( ! is_single() ) {
		$more = sprintf( '<a class="shoyeb-read-more text-white mt-3 btn btn-info" href="%1$s">%2$s</a>',
			get_permalink( get_the_ID() ),
			__( 'Read more', 'shoyeb' )
		);
	}

	return $more;
}



function shoyeb_pagination() {

	$allowed_tags = [
		'span' => [
			'class' => []
		],
		'a' => [
			'class' => [],
			'href' => [],
		]
	];

	$args = [
		'before_page_number' => '<span class="btn border border-secondary mr-2 mb-2">',
		'after_page_number' => '</span>',
	];

	printf( '<nav class="shoyeb-pagination clearfix">%s</nav>', wp_kses( paginate_links( $args ), $allowed_tags ) );
}