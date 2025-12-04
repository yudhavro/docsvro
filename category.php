<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<div class="container">
    <header>
        <h1><?php single_cat_title(); ?></h1>
        <p><?php echo esc_html(category_description() ?: 'Panduan dalam kategori ini.'); ?></p>
    </header>
    <?php if(have_posts()): ?>
        <div class="card-grid">
            <?php while(have_posts()): the_post(); ?>
                <a class="card" href="<?php the_permalink(); ?>">
                    <h3><?php the_title(); ?></h3>
                    <p><?php echo wp_trim_words(get_the_excerpt(), 22); ?></p>
                    <div class="meta">Diperbarui: <?php echo get_the_modified_date(); ?></div>
                </a>
            <?php endwhile; ?>
        </div>
        <div class="container" style="padding-top:12px">
            <?php the_posts_pagination(); ?>
        </div>
    <?php else: ?>
        <p>Belum ada panduan dalam kategori ini.</p>
    <?php endif; ?>
</div>
<?php get_footer(); ?>