<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<div class="site-wrap">
    <header class="site-header" role="banner">
        <div class="header-inner">
            <p class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a></p>
            <?php echo get_search_form(); ?>
            <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="Buka menu">☰</button>
            <?php if ( is_singular('post') ) : ?>
            <button class="left-sidebar-toggle" aria-controls="doc-left-sidebar" aria-expanded="false" aria-label="Buka navigasi panduan"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg> All</button>
            <?php endif; ?>
            <nav id="primary-menu" class="primary-nav" aria-label="Navigasi utama">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => 'menu',
                    'fallback_cb' => false
                ]);
                ?>
            </nav>
        </div>
        
    </header>
    <div class="sub-header">
        <div class="sub-header-inner">
            <?php docsvro_breadcrumb(); ?>
        </div>
    </div>
    <main class="site-main" role="main">
