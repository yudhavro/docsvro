<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<div class="container">
    <?php if(have_posts()): ?>
        <div class="card-grid">
            <?php while(have_posts()): the_post(); ?>
                <a class="card" href="<?php the_permalink(); ?>">
                    <h3><?php the_title(); ?></h3>
                    <p><?php echo wp_trim_words(get_the_excerpt(), 22); ?></p>
                    <div class="meta">Kategori: <?php the_category(', '); ?></div>
                </a>
            <?php endwhile; ?>
        </div>
        <div class="container" style="padding-top:12px">
            <?php the_posts_pagination(); ?>
        </div>
    <?php else: ?>
        <p>Belum ada panduan. Silakan membuat postingan dokumentasi.</p>
    <?php endif; ?>
</div>
<?php get_footer(); ?>