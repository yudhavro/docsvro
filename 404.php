<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<div class="container">
    <h1>Halaman tidak ditemukan</h1>
    <p>Maaf, halaman yang Anda cari tidak tersedia. Coba gunakan pencarian atau kembali ke <a href="<?php echo esc_url(home_url('/')); ?>">beranda</a>.</p>
    <?php echo get_search_form(); ?>
    <h2>Panduan Terbaru</h2>
    <div class="card-grid">
        <?php $recent = new WP_Query(['posts_per_page' => 6]); while($recent->have_posts()): $recent->the_post(); ?>
            <article class="card">
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <p><?php echo wp_trim_words(get_the_excerpt(), 22); ?></p>
            </article>
        <?php endwhile; wp_reset_postdata(); ?>
    </div>
</div>
<?php get_footer(); ?>