<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<div class="container">
    <h2>Dokumentasi</h2>
    <p>Jelajahi kategori dokumentasi produk. Semua konten dalam Bahasa Indonesia.</p>

    <?php
    $categories = get_categories([
        'parent' => 0,
        'hide_empty' => false
    ]);
    if(!empty($categories)):
    ?>
        <div class="card-grid">
            <?php foreach($categories as $cat): ?>
                <a class="card" href="<?php echo esc_url(get_category_link($cat)); ?>">
                    <h3><?php echo esc_html($cat->name); ?></h3>
                    <p><?php echo esc_html($cat->description ?: 'Kumpulan panduan terkait '.$cat->name); ?></p>
                    <div class="meta">Total: <?php echo intval($cat->count); ?></div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Belum ada kategori. Tambahkan kategori untuk mulai menyusun dokumentasi.</p>
    <?php endif; ?>
</div>
<?php get_footer(); ?>