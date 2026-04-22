<?php
/*
 * Template Name: Animales
 */
?>
<?php
get_header();

while ( have_posts() ) : the_post();

    get_template_part( 'template-parts/content', 'animal' );

endwhile;

get_footer();
?>