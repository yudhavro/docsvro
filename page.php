<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<div class="container">
    <article class="post-content">
        <?php if(have_posts()): while(have_posts()): the_post(); ?>
            <header><h1><?php the_title(); ?></h1></header>
            <div class="entry-content"><?php the_content(); ?></div>
        <?php endwhile; endif; ?>
    </article>
</div>
<?php get_footer(); ?>