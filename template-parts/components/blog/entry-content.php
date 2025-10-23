



<?php 

if ( ! is_single() ) {

?>

    
		<div class="truncate-4">
			<?php shoyeb_the_excerpt( 200 ); ?>
            <?php echo shoyeb_excerpt_more(); ?>
		</div>


 

 <?php  } else { ?>

    <div class="post-content">
			 <p><?=the_content();?></p>
		</div>

<?php } ?>



<?php








