<?php get_header(); ?>
<?php while (have_posts()) : the_post(); $hero = ds_scuderia_get_hero_media(); ?>
<section class="hero hero-page product-hero">
    <?php if (!empty($hero['video'])): ?><video autoplay muted loop playsinline class="hero-media"><source src="<?php echo esc_url($hero['video']); ?>" type="video/mp4"></video><?php endif; ?>
    <?php if (empty($hero['video']) && !empty($hero['image'])): ?><div class="hero-bg" style="background-image:url('<?php echo esc_url($hero['image']); ?>')"></div><?php endif; ?>
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <p class="eyebrow">Product Details</p>
        <h1><?php echo esc_html(function_exists('ds_scuderia_product_display_title') ? ds_scuderia_product_display_title(get_the_ID()) : get_the_title()); ?></h1>
        <?php $subtitle = get_post_meta(get_the_ID(), '_ds_subtitle', true); if ($subtitle): ?>
            <p><?php echo esc_html($subtitle); ?></p>
        <?php endif; ?>
    </div>
</section>

<section class="container product-detail">
    <div class="product-detail-grid">
        <article class="product-copy">
            <?php if (has_post_thumbnail()): ?>
                <figure class="single-product-image"><?php the_post_thumbnail('large'); ?></figure>
            <?php else: ?>
                <figure class="single-product-image product-image-placeholder"><span><?php echo esc_html(get_post_meta(get_the_ID(), '_ds_icon_label', true) ?: mb_substr(get_the_title(), 0, 2)); ?></span></figure>
            <?php endif; ?>

            <div class="product-main-content">
                <?php the_content(); ?>
                <?php echo do_shortcode('[ds_scuderia_product_gallery]'); ?>
                <?php echo do_shortcode('[ds_scuderia_product_details]'); ?>
            </div>
        </article>

        <aside class="product-summary-card">
            <h2>Summary</h2>
            <?php echo do_shortcode('[ds_scuderia_product_summary]'); ?>
            <?php echo do_shortcode('[ds_scuderia_product_brochure]'); ?>
            <a class="btn btn-primary" href="<?php echo esc_url(get_permalink(get_page_by_path('contact-us')) ?: home_url('/contact-us/')); ?>">Inquire about this product</a>
        </aside>
    </div>
</section>

<?php endwhile; ?>
<?php get_footer(); ?>
