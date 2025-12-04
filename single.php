<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<div class="post-layout">
        <aside class="left" id="doc-left-sidebar" aria-label="Navigasi panduan">
            <?php echo docsvro_categories_posts_nav(); ?>
        </aside>
        <article class="post-content">
            <header>
                <h1><?php the_title(); ?></h1>
                <div class="post-meta" aria-label="Informasi artikel">
                    <div class="meta-dates">
                        <span class="published">Tayang <?php echo esc_html(get_the_date('j M Y')); ?></span>
                        <?php 
                        $publishedU = get_the_date('U');
                        $modifiedU = get_the_modified_date('U');
                        if($modifiedU && $modifiedU !== $publishedU): ?>
                            <span class="sep">|</span>
                            <span class="updated">Diperbarui <?php echo esc_html(get_the_modified_date('j M Y')); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="meta-author">
                        <?php 
                        // Ambil author_id dari post yang sedang ditampilkan (aman meski di luar the_loop)
                        $author_id = get_post_field('post_author', get_queried_object_id());
                        echo get_avatar($author_id, 28, '', '', ['class'=>'author-avatar']); 
                        ?>
                        <span class="byline">Ditulis oleh:</span>
                        <span class="author-name"><?php echo esc_html(get_the_author_meta('display_name', $author_id)); ?></span>
                    </div>
                </div>
            </header>
            <?php if(have_posts()): while(have_posts()): the_post(); ?>
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
                <?php 
                    // Navigasi mengikuti urutan di sidebar kiri: kategori (parent=0, A-Z),
                    // lalu post di tiap kategori (judul A-Z), dan berjalan lintas kategori.
                    $cats = get_categories(['parent'=>0,'hide_empty'=>false,'orderby'=>'name','order'=>'ASC']);
                    $ordered_posts = [];
                    foreach($cats as $cat){
                        $posts_in_cat = get_posts(['numberposts'=>-1,'category'=>$cat->term_id,'orderby'=>'title','order'=>'ASC']);
                        foreach($posts_in_cat as $p){ $ordered_posts[] = $p; }
                    }
                    $current_id = get_the_ID();
                    $index = -1;
                    foreach($ordered_posts as $i=>$p){ if($p->ID === $current_id){ $index = $i; break; } }
                    $prev = ($index > 0) ? $ordered_posts[$index-1] : null;
                    $next = ($index !== -1 && $index < count($ordered_posts)-1) ? $ordered_posts[$index+1] : null;
                ?>
                <nav class="post-nav" aria-label="Navigasi panduan">
                    <?php if($prev): ?>
                        <a class="nav-card prev" href="<?php echo esc_url(get_permalink($prev)); ?>">
                            <span class="chev" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z"></path></svg>
                            </span>
                            <span class="label">Sebelumnya</span>
                            <span class="title"><?php echo esc_html(get_the_title($prev)); ?></span>
                        </a>
                    <?php endif; ?>
                    <?php if($next): ?>
                        <a class="nav-card next" href="<?php echo esc_url(get_permalink($next)); ?>">
                            <span class="chev" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M8.59 16.59 13.17 12 8.59 7.41 10 6l6 6-6 6z"></path></svg>
                            </span>
                            <span class="label">Selanjutnya</span>
                            <span class="title"><?php echo esc_html(get_the_title($next)); ?></span>
                        </a>
                    <?php endif; ?>
                </nav>
            <?php endwhile; endif; ?>
        </article>
        <aside class="toc-right">
            <?php echo docsvro_build_toc(get_post()); ?>
        </aside>
    </div>
</div>
<?php get_footer(); ?>