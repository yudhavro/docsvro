<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
    </main>
    <footer class="site-footer" role="contentinfo">
        <div class="footer-inner">
            &copy; <?php echo date('Y'); ?> Docsvro oleh <a href="https://yudhavro.com" rel="author">Yudhavro</a>. Dibangun untuk dokumentasi SaaS.
        </div>
    </footer>
</div>
<?php // Overlay untuk sidebar kiri pada mobile ?>
<div id="left-sidebar-overlay" class="sidebar-overlay" aria-hidden="true"></div>
<?php wp_footer(); ?>
</body>
</html>