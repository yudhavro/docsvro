<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<div class="container">
    <header>
        <h1>Hasil pencarian: "<?php echo esc_html(get_search_query()); ?>"</h1>
    </header>
    <?php if(have_posts()): ?>
        <div class="card-grid">
            <?php while(have_posts()): the_post(); ?>
                <a class="card" href="<?php the_permalink(); ?>">
                    <h3><?php the_title(); ?></h3>
                    <p><?php echo wp_trim_words(get_the_excerpt(), 24); ?></p>
                    <div class="meta">Kategori: <?php the_category(', '); ?></div>
                </a>
            <?php endwhile; ?>
        </div>
        <div class="container" style="padding-top:12px">
            <?php the_posts_pagination(); ?>
        </div>
    <?php else: ?>
        <p>Tidak ada hasil yang cocok. Coba kata kunci lain.</p>
    <?php endif; ?>
</div>
<?php get_footer(); ?>