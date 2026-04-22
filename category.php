<?php get_header(); ?>

    <main class="container">
        <h1 class="category-title">Categoría: <?php single_cat_title(); ?></h1>

        <?php if (have_posts()) : ?>
            <div class="post-list">
                <?php while (have_posts()) : the_post(); ?>
                <article class="post">
                    <h2 class="post-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>
                    <div class="post-thumbnail"><?php the_post_thumbnail(); ?></div>
                    <div class="content">
                        <?php the_excerpt(); ?>
                    </div>
                    <a href="<?php the_permalink(); ?>">Ver más</a>
                </article>
                <?php endwhile;?>
            </div>
        <?php else: ?>
            <p><?php esc_html_e('Sorry, no posts found in this category') ?></p>
        <?php endif;?>
    </main>

<?php get_footer(); ?>