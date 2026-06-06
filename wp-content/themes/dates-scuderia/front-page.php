<?php get_header(); ?>
<?php
$page_id = get_queried_object_id();
$hero = ds_scuderia_get_hero_media($page_id);
$hero_text = ds_scuderia_get_hero_text($page_id);
$heading = $hero_text['heading'] ?: 'Best-in-class products and innovative services for agricultural producers.';
$eyebrow = $hero_text['eyebrow'] ?: 'Passion for Excellence';
$intro = $hero_text['intro'] ?: 'We help agricultural producers lessen disease pressure, increase biosecurity, improve efficiency, and enhance the overall growth of their operations.';
$button_text = $hero_text['button_text'] ?: 'Find Out More';
$button_url = $hero_text['button_url'] ?: home_url('/who-we-are/');

$feature_cards = [
    ['Swine', 'Pharmaceuticals, additives, equipment, and farm biosecurity.'],
    ['Poultry', 'Performance, health, and production support.'],
    ['Aquaculture', 'Digestive integrity, disease control, and water quality assurance.'],
    ['Crop Nutrition', 'Fertility, soil conditioning, and precision farming.'],
    ['Swine Equipment', 'Swine weighing scale, sperm analyzer, and precision tools.'],
];

$suppliers_raw = get_theme_mod('ds_home_supplier_names', "Farmabase\nXVet GmbH\nPeruvian Pharmaceutical\nCima\nAidmics\nADM");
$suppliers = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $suppliers_raw)));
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

<section class="intro-section container two-col">
    <div>
        <p class="eyebrow red"><?php echo esc_html(get_theme_mod('ds_home_intro_eyebrow', 'Quick, Bold, Decisive')); ?></p>
        <h2><?php echo esc_html(get_theme_mod('ds_home_intro_title', 'Direct importation and distribution of high-end agricultural products.')); ?></h2>
        <p><?php echo esc_html(get_theme_mod('ds_home_intro_text', 'We are a company engaged in the direct importation and distribution of high-end products related to helping agricultural producers achieve their goals related to lessening disease pressure, increasing biosecurity, improving efficiency, and enhancing the overall growth of their operations, among others. We also provide services related to these matters for our clients.')); ?></p>
    </div>

    <div class="feature-card-list">
        <?php foreach ($feature_cards as $card): ?>
            <div class="feature-card"><strong><?php echo esc_html($card[0]); ?></strong><span><?php echo esc_html($card[1]); ?></span></div>
        <?php endforeach; ?>
    </div>
</section>

<?php
if (shortcode_exists('ds_scuderia_home_offerings')) {
    echo do_shortcode(sprintf(
        '[ds_scuderia_home_offerings eyebrow="%s" title="%s" intro="%s"]',
        esc_attr(get_theme_mod('ds_home_offerings_eyebrow', 'What We’re Offering')),
        esc_attr(get_theme_mod('ds_home_offerings_title', 'Best-in-class products and innovative services')),
        esc_attr(get_theme_mod('ds_home_offerings_intro', 'We only offer the highest quality products from the most reputable suppliers to ensure improved performance and a satisfying experience for everyone.'))
    ));
}
?>

<section class="products-cta-band container">
    <div>
        <p class="eyebrow red"><?php echo esc_html(get_theme_mod('ds_home_products_eyebrow', 'Products & Services')); ?></p>
        <h2><?php echo esc_html(get_theme_mod('ds_home_products_title', 'Research-based and high-performance products')); ?></h2>
        <p><?php echo esc_html(get_theme_mod('ds_home_products_text', 'Browse Scuderia products by species and classification on the Products page.')); ?></p>
    </div>
    <a class="btn btn-primary" href="<?php echo esc_url(home_url('/products/')); ?>"><?php echo esc_html(get_theme_mod('ds_home_products_button', 'View Product Categories')); ?></a>
</section>

<section class="suppliers-section container">
    <p class="eyebrow red"><?php echo esc_html(get_theme_mod('ds_home_suppliers_eyebrow', 'Our Trusted Suppliers')); ?></p>
    <h2><?php echo esc_html(get_theme_mod('ds_home_suppliers_title', 'Trusted supplier network')); ?></h2>
    <p><?php echo esc_html(get_theme_mod('ds_home_suppliers_text', 'We bring you only the best possible products from these suppliers. We want to ensure great performance and reliability when addressing your concerns or helping you exceed your goals.')); ?></p>
    <?php if (!empty($suppliers)): ?>
        <div class="supplier-grid">
            <?php foreach ($suppliers as $supplier): ?>
                <div><?php echo esc_html($supplier); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="contact-band">
    <div class="container two-col">
        <div>
            <p class="eyebrow"><?php echo esc_html(get_theme_mod('ds_home_contact_eyebrow', 'Contact Us')); ?></p>
            <h2><?php echo esc_html(get_theme_mod('ds_home_contact_title', 'Ready to discuss your farm or production requirements?')); ?></h2>
        </div>
        <div>
            <?php $email = get_theme_mod('ds_home_contact_email', 'admin@scuderiaph.com'); ?>
            <p>Email: <a href="mailto:<?php echo antispambot(esc_attr($email)); ?>"><?php echo antispambot(esc_html($email)); ?></a></p>
            <?php $phone = get_theme_mod('ds_home_contact_phone', '+639228347984'); if ($phone): ?><p>Phone: <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a></p><?php endif; ?>
            <a class="btn btn-light" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact Us</a>
        </div>
    </div>
</section>

<?php if (get_theme_mod('ds_home_show_page_content', 0)): ?>
<section class="page-content home-editable-content">
    <?php while (have_posts()) : the_post(); ?>
        <?php the_content(); ?>
    <?php endwhile; ?>
</section>
<?php endif; ?>
<?php get_footer(); ?>
