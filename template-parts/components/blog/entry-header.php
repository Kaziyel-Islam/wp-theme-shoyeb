

<?php


$the_post_id   = get_the_ID();

$has_post_thumbnail = get_the_post_thumbnail( $the_post_id );

?>



<div class="entry-header">
	<?php
	// Featured image
        if ( is_single() || is_page() && $has_post_thumbnail ) {
            ?>
            <div class="entry-image">
                
                    <figure class="img-container">
                        <?php

                            the_post_thumbnail();
                        ?>
                    </figure>
                
            </div>
            <?php
        }else{ 
        
            ?>

             <div class="entry-image mb-3">
                <a class="d-block" href="<?php echo esc_url( get_permalink() ); ?>">
                    <figure class="img-container">
                        <?php

                            the_post_thumbnail( array( 300, 250 ) );
                        ?>
                    </figure>
                </a>
            </div>
        <?php

        }
    ?>
    
    <!-- Post Title -->

    <?php  

        if ( is_single() || is_page() ) {

         ?>
        <h1 class="entry-title">
            
                <?php the_title(); ?>
            
        </h1>

   <?php  } else { ?>

                 <h2 class="entry-title">
                <a href="<?php echo esc_url( get_permalink() ); ?>">
                    <?php the_title(); ?>
                </a>
        </h2>

    <?php } ?>

    

    


</div>