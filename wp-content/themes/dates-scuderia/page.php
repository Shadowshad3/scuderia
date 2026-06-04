<?php get_header(); ?>
<?php while (have_posts()) : the_post(); $hero = ds_scuderia_get_hero_media(); $hero_text = ds_scuderia_get_hero_text(); ?>
<section class="hero hero-page">
    <?php if (!empty($hero['video'])): ?><video autoplay muted loop playsinline class="hero-media"><source src="<?php echo esc_url($hero['video']); ?>" type="video/mp4"></video><?php endif; ?>
    <?php if (empty($hero['video']) && !empty($hero['image'])): ?><div class="hero-bg" style="background-image:url('<?php echo esc_url($hero['image']); ?>')"></div><?php endif; ?>
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <p class="eyebrow"><?php echo esc_html($hero_text['eyebrow'] ?: 'Scuderia'); ?></p>
        <h1><?php echo esc_html($hero_text['heading'] ?: get_the_title()); ?></h1>
        <?php if (!empty($hero_text['intro'])): ?><p><?php echo esc_html($hero_text['intro']); ?></p><?php endif; ?>
        <?php if (!empty($hero_text['button_text']) && !empty($hero_text['button_url'])): ?><a class="btn btn-primary" href="<?php echo esc_url($hero_text['button_url']); ?>"><?php echo esc_html($hero_text['button_text']); ?></a><?php endif; ?>
    </div>
</section>
<section class="page-content container">
    <?php the_content(); ?>
</section>
<?php endwhile; ?>
<?php get_footer(); ?>
