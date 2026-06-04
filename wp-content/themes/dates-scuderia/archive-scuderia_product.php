<?php
/**
 * Product archive page.
 * This makes /products/ show the category chooser instead of the default product list.
 */
get_header();
?>
<section class="hero hero-page product-archive-hero">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <p class="eyebrow">Scuderia</p>
        <h1>Products</h1>
        <p>Browse our product library by species and classification.</p>
    </div>
</section>

<section class="page-content container product-archive-content">
    <?php echo do_shortcode('[ds_scuderia_product_tabs]'); ?>
</section>
<?php get_footer(); ?>
