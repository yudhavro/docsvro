<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Docsvro Theme functions
 */

define('DOCSVRO_VERSION', '1.2.0');

// Theme supports
add_action('after_setup_theme', function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption','style','script']);
    register_nav_menus([
        'primary' => __('Menu Utama', 'docsvro'),
    ]);
});

// Enqueue CSS & JS
add_action('wp_enqueue_scripts', function(){
    wp_enqueue_style('docsvro-style', get_stylesheet_uri(), [], DOCSVRO_VERSION);
    wp_enqueue_script('docsvro-main', get_template_directory_uri() . '/assets/js/main.js', [], DOCSVRO_VERSION, true);
});

// Matikan emoji untuk ringan
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

// Meta SEO dasar: description, canonical, OpenGraph, JSON-LD
add_action('wp_head', function(){
    if(is_singular()){
        global $post;
        $desc = wp_strip_all_tags(has_excerpt($post) ? get_the_excerpt($post) : wp_trim_words(strip_shortcodes($post->post_content), 30));
        $url = get_permalink($post);
        $title = wp_get_document_title();
        echo '<meta name="description" content="'. esc_attr($desc) .'" />' . "\n";
        echo '<link rel="canonical" href="'. esc_url($url) .'" />' . "\n";
        echo '<meta property="og:type" content="article" />' . "\n";
        echo '<meta property="og:title" content="'. esc_attr($title) .'" />' . "\n";
        echo '<meta property="og:description" content="'. esc_attr($desc) .'" />' . "\n";
        echo '<meta property="og:url" content="'. esc_url($url) .'" />' . "\n";
        if(has_post_thumbnail($post)){
            $img = get_the_post_thumbnail_url($post, 'large');
            echo '<meta property="og:image" content="'. esc_url($img) .'" />' . "\n";
        }
        // JSON-LD Article
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $title,
            'description' => $desc,
            'datePublished' => get_the_date('c', $post),
            'dateModified' => get_the_modified_date('c', $post),
            'author' => [
                '@type' => 'Person',
                'name' => get_the_author_meta('display_name', $post->post_author)
            ],
            'mainEntityOfPage' => $url,
        ];
        if(has_post_thumbnail($post)){
            $data['image'] = [get_the_post_thumbnail_url($post, 'large')];
        }
        echo '<script type="application/ld+json">'. wp_json_encode($data) .'</script>' . "\n";
    }
});

/**
 * Breadcrumb sederhana berbasis kategori
 */
function docsvro_breadcrumb(){
    $home_url = home_url('/');
    $crumbs = [
        [
            'name' => 'Beranda',
            'url' => esc_url_raw($home_url),
            'html' => '<a href="'. esc_url($home_url) .'">Beranda</a>'
        ]
    ];

    if(is_category()){
        $term = get_queried_object();
        if($term && !is_wp_error($term)){
            $name = wp_strip_all_tags($term->name);
            $crumbs[] = [
                'name' => $name,
                'html' => esc_html($name)
            ];
        }
    } elseif(is_singular('post')) {
        $cats = get_the_category();
        if(!empty($cats)){
            $cat = $cats[0];
            $cat_link = get_category_link($cat);
            if(!is_wp_error($cat_link)){
                $crumbs[] = [
                    'name' => wp_strip_all_tags($cat->name),
                    'url' => esc_url_raw($cat_link),
                    'html' => '<a href="'. esc_url($cat_link) .'">'. esc_html($cat->name) .'</a>'
                ];
            }
        }
        $title = get_the_title();
        if($title){
            $crumbs[] = [
                'name' => wp_strip_all_tags($title),
                'html' => esc_html($title)
            ];
        }
    } elseif(is_search()){
        $label = __('Pencarian', 'docsvro');
        $crumbs[] = [
            'name' => wp_strip_all_tags($label),
            'html' => esc_html($label)
        ];
    } elseif(is_page()){
        $title = get_the_title();
        if($title){
            $crumbs[] = [
                'name' => wp_strip_all_tags($title),
                'url' => esc_url_raw(get_permalink()),
                'html' => esc_html($title)
            ];
        }
    }

    $output = '<nav class="breadcrumb" aria-label="Anda di sini">';
    $parts = [];
    foreach($crumbs as $crumb){
        $parts[] = $crumb['html'];
    }
    $output .= implode(' › ', $parts);
    $output .= '</nav>';

    if(count($crumbs) > 1){
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => []
        ];
        $position = 1;
        foreach($crumbs as $crumb){
            $item = [
                '@type' => 'ListItem',
                'position' => $position,
                'name' => $crumb['name']
            ];
            if(!empty($crumb['url'])){
                $item['item'] = $crumb['url'];
            }
            $schema['itemListElement'][] = $item;
            $position++;
        }
        $output .= '<script type="application/ld+json">'. wp_json_encode($schema) .'</script>';
    }

    echo $output;
}

/**
 * Tambah id anchor ke h2/h3 pada konten agar TOC bisa menaut
 */
add_filter('the_content', function($content){
    if(!is_singular('post')) return $content;
    $content = preg_replace_callback('/<h([23])>(.*?)<\/h[23]>/', function($m){
        $level = $m[1];
        $text = wp_strip_all_tags($m[2]);
        $slug = sanitize_title($text);
        return '<h'. $level .' id="'. $slug .'">'. $m[2] .'</h'. $level .'>';
    }, $content);
    return $content;
});

/**
 * Buat daftar TOC dari konten post
 */
function docsvro_build_toc($post){
    $html = $post->post_content;
    $sections = [];
    $current = null;
    if(preg_match_all('/<h([23])[^>]*id="([^"]+)"[^>]*>(.*?)<\/h[23]>/', $html, $matches, PREG_SET_ORDER)){
        foreach($matches as $m){
            $level = intval($m[1]);
            $id = $m[2];
            $text = wp_strip_all_tags($m[3]);
            if($level === 2){
                $current = ['id'=>$id,'text'=>$text,'children'=>[]];
                $sections[] = $current;
            } elseif($level === 3){
                if($current){
                    $current['children'][] = ['id'=>$id,'text'=>$text];
                } else {
                    // Jika tidak ada H2 sebelumnya, treat sebagai H2 mandiri
                    $sections[] = ['id'=>$id,'text'=>$text,'children'=>[]];
                }
            }
        }
    }
    if(empty($sections)) return '';
    $uid = 'toc-content-' . intval($post->ID);
    // Kembali ke output default: hanya kontainer .toc tanpa wrapper/toggle
    $out = '<div id="'. esc_attr($uid) .'" class="toc" role="navigation" aria-label="Daftar isi"><h4>Daftar isi</h4><ul>';
    foreach($sections as $sec){
        $out .= '<li><a href="#'. esc_attr($sec['id']) .'">'. esc_html($sec['text']) .'</a>';
        if(!empty($sec['children'])){
            $out .= '<ul>';
            foreach($sec['children'] as $child){
                $out .= '<li class="level-3"><a href="#'. esc_attr($child['id']) .'">'. esc_html($child['text']) .'</a></li>';
            }
            $out .= '</ul>';
        }
        $out .= '</li>';
    }
    $out .= '</ul></div>';
    return $out;
}

/**
 * Utility: Search form placeholder dalam Bahasa Indonesia
 */
add_filter('get_search_form', function($form){
    // Form pencarian tanpa tombol, dengan ikon di dalam input
    $svg = '<svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 0 0 1.57-4.23C15.99 6.01 12.98 3 9.5 3S3.01 6.01 3.01 9.5 6.02 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"></path></svg>';
    $form = '<form role="search" method="get" class="search-form" action="'. esc_url(home_url('/')) .'">'
          . '<label class="sr-only" for="s">Pencarian</label>'
          . '<div class="search-input-wrap">' . $svg
          . '<input type="search" id="s" class="search-field" placeholder="Cari dokumentasi…" value="'. esc_attr( get_search_query() ) .'" name="s" />'
          . '</div>'
          . '</form>';
    return $form;
});
/**
 * Sidebar kiri: daftar semua kategori dan semua post di tiap kategori
 */
function docsvro_categories_posts_nav(){
    $cats = get_categories(['parent'=>0,'hide_empty'=>false,'orderby'=>'name','order'=>'ASC']);
    if(empty($cats)) return '';
    $out = '<nav class="docs-nav" aria-label="Navigasi panduan"><ul>';
    foreach($cats as $cat){
        $out .= '<li><a href="'. esc_url(get_category_link($cat)) .'">'. esc_html($cat->name) .'</a>';
        $posts = get_posts(['numberposts'=>-1,'category'=>$cat->term_id,'orderby'=>'title','order'=>'ASC']);
        if(!empty($posts)){
            $out .= '<ul class="posts">';
            foreach($posts as $p){
                $cls = (is_singular('post') && get_the_ID() === $p->ID) ? ' class="current"' : '';
                $out .= '<li'. $cls .'><a href="'. esc_url(get_permalink($p)) .'">'. esc_html(get_the_title($p)) .'</a></li>';
            }
            $out .= '</ul>';
        }
        $out .= '</li>';
    }
    $out .= '</ul></nav>';
    return $out;
}