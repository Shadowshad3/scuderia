<?php if (!defined('ABSPATH')) { exit; } ?>
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <?php if (has_custom_logo()) { the_custom_logo(); } else { ?>
                <img class="footer-logo" src="<?php echo ds_scuderia_asset('images/scuderia-logo.png'); ?>" alt="Scuderia" />
            <?php } ?>
            <p><?php echo esc_html(get_theme_mod('ds_footer_tagline', 'Passion for Excellence')); ?></p>
        </div>
        <div>
            <h3>Contact Us</h3>
            <?php $email = get_theme_mod('ds_footer_email', 'admin@scuderiaph.com'); ?>
            <p>Email: <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></p>
            <?php $phone = get_theme_mod('ds_footer_phone', '+639228347984'); if ($phone): ?><p>Phone: <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a></p><?php endif; ?>
            <p><?php echo nl2br(esc_html(get_theme_mod('ds_footer_address', 'Villa Scuderia, 178 Libis Kaliwa, Duhat, Bocaue, Bulacan'))); ?></p>
        </div>
        <div>
            <h3>Explore</h3>
            <?php wp_nav_menu(['theme_location' => 'footer', 'container' => false, 'fallback_cb' => false]); ?>
        </div>
    </div>
    <div class="footer-bottom">© <?php echo esc_html(date('Y')); ?> <?php echo esc_html(get_theme_mod('ds_footer_copyright', 'Scuderia Marketing and Distribution Corporation. Website by Date Solutions.')); ?></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
