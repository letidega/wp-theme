<?php get_header(); ?>


    <main class = "main-content">
        
    <?php while (have_posts()) : the_post(); ?>

    <article class="post">
        <h1 class="post-title"><?php the_title(); ?> </h1>
        <div class="post-thumbnail">
            <?php the_post_thumbnail(); ?>
        </div>
        <div class="post-content">
            <?php the_content(); ?>
        </div>
    </article>

    <?php endwhile; ?>
        
    </main>

<?php get_footer(); ?>