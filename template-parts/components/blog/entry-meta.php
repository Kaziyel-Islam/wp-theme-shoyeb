


<?php
    // Post date info
    ?>
    <div class="entry-meta">
        <span class="published-date">
            <strong>Published:</strong> <?php echo get_the_date('j M, Y • g:i A'); ?>
        </span>
        <?php
        // Only show "Updated" if the post has been modified
        if ( get_the_modified_time() != get_the_time() ) {
            ?>
            <span class="updated-date">
                <strong>Updated:</strong> <?php echo get_the_modified_date('j M, Y • g:i A'); ?>
            </span>
            <?php
        }
        ?>
     </div>

<span class="entry-author" data-author-id="<?php echo esc_attr( get_the_author_meta('ID') ); ?>">
    <strong>Author:</strong>
    <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta('ID') ) ); ?>">
        <?php the_author(); ?>
    </a>
</span>