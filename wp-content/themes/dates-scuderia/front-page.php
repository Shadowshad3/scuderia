<?php get_header(); ?>
<?php
$page_id = get_queried_object_id();
$hero = ds_scuderia_get_hero_media($page_id);
$hero_text = ds_scuderia_get_hero_text($page_id);
$heading = $hero_text['heading'] ?: get_the_title($page_id);
$eyebrow = $hero_text['eyebrow'] ?: 'Passion for Excellence';
$intro = $hero_text['intro'] ?: '';
$button_text = $hero_text['button_text'] ?: '';
$button_url = $hero_text['button_url'] ?: '';
?>
<section class="hero hero-home">
    <?php if (!empty($hero['video'])): ?><video autoplay muted loop playsinline class="hero-media"><source src="<?php echo esc_url($hero['video']); ?>" type="video/mp4"></video><?php endif; ?>
    <?php if (empty($hero['video']) && !empty($hero['image'])): ?><div class="hero-bg" style="background-image:url('<?php echo esc_url($hero['image']); ?>')"></div><?php endif; ?>
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <p class="eyebrow"><?php echo esc_html($eyebrow); ?></p>
        <h1><?php echo esc_html($heading); ?></h1>
        <?php if ($intro): ?><p><?php echo esc_html($intro); ?></p><?php endif; ?>
        <?php if ($button_text && $button_url): ?><a class="btn btn-primary" href="<?php echo esc_url($button_url); ?>"><?php echo esc_html($button_text); ?></a><?php endif; ?>
    </div>
</section>

<section class="page-content home-editable-content">
    <?php while (have_posts()) : the_post(); ?>
        <?php the_content(); ?>
    <?php endwhile; ?>
</section>
<?php get_footer(); ?>
