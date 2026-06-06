<?php
if (!defined('ABSPATH')) { exit; }

function ds_scuderia_seed_pages() {
    if (get_option('ds_scuderia_pages_seeded')) { return; }
    $pages = [
        'Home' => '<section class="intro-section container two-col"><div><p class="eyebrow red">Quick, Bold, Decisive</p><h2>Direct importation and distribution of high-end agricultural products.</h2><p>We are a company engaged in the direct importation and distribution of high-end products related to helping agricultural producers achieve their goals related to lessening disease pressure, increasing biosecurity, improving efficiency, and enhancing the overall growth of their operations, among others. We also provide services related to these matters for our clients.</p></div><div class="feature-card-list"><div class="feature-card"><strong>Swine</strong><span>Pharmaceuticals, additives, equipment, and farm biosecurity.</span></div><div class="feature-card"><strong>Poultry</strong><span>Performance, health, and production support.</span></div><div class="feature-card"><strong>Aquaculture</strong><span>Digestive integrity, disease control, and water quality assurance.</span></div><div class="feature-card"><strong>Crop Nutrition</strong><span>Fertility, soil conditioning, and precision farming.</span></div><div class="feature-card"><strong>Swine Equipment</strong><span>Swine weighing scale, sperm analyzer, and precision tools.</span></div></div></section>[ds_scuderia_home_offerings]<section class="products-cta-band container"><div><p class="eyebrow red">Products & Services</p><h2>Research-based and high-performance products</h2><p>Browse Scuderia products by species and classification on the Products page.</p></div><a class="btn btn-primary" href="/products/">View Product Categories</a></section><section class="suppliers-section container"><p class="eyebrow red">Our Trusted Suppliers</p><h2>Trusted supplier network</h2><p>We bring you only the best possible products from these suppliers. We want to ensure great performance and reliability when addressing your concerns or helping you exceed your goals.</p><div class="supplier-grid"><div>Farmabase</div><div>XVet GmbH</div><div>Peruvian Pharmaceutical</div><div>Cima</div><div>Aidmics</div><div>ADM</div></div></section><section class="contact-band"><div class="container two-col"><div><p class="eyebrow">Contact Us</p><h2>Ready to discuss your farm or production requirements?</h2></div><div><p>Email: <a href="mailto:admin@scuderiaph.com">admin@scuderiaph.com</a></p><a class="btn btn-light" href="/contact-us/">Contact Us</a></div></div></section>',
        'Who We Are' => '<section class="who-section"><h2>Who We Are</h2><div class="who-lead"><p>We are a company engaged in the distribution of branded products for swine, poultry, other livestock species, and crops. Established in 2003, the company markets high-quality, research-based products such as veterinary pharmaceuticals, feed additives, specialty chemicals, and farming equipment.</p><p>Among the company’s major suppliers are Farmabase of Brazil, XVet GmbH of Germany, Peruvian Pharmaceutical of Peru, Cima from Italy, and Aidmics of Taiwan.</p></div><div class="red-divider"></div><div class="mission-vision-grid"><article class="mv-card"><div class="mv-icon">🎯</div><h2>Mission</h2><p>To deliver effective, sustainable, and research-based products and services at reasonable prices; with excellent after-sales service to establish a loyal and satisfied customer base.</p></article><article class="mv-card"><div class="mv-icon">🚀</div><h2>Vision</h2><p>To become a leading partner of agricultural and food producers by providing best-in-class products and innovative services to drive the food security and well-being of our nation.</p></article></div>[ds_scuderia_history_timeline]<div class="name-inspiration"><h2>Inspiration Behind the Name</h2><p>The company rebranded to Scuderia as it was inspired by the sustained dominance of Scuderia Ferrari and Michael Schumacher in Formula 1.</p></div><h2>Core Competencies</h2><p class="core-intro">We make sure that everyone in our team embodies these values not only in the workplace, but also in our daily lives. We seek constant improvement and always nurture our Passion for Excellence.</p><div class="competency-grid"><article class="competency-card"><div class="competency-icon">🤝</div><div><h3>Be an active contributor</h3><p>Deliver meaningful contributions to our partners and the agricultural industry.</p></div></article><article class="competency-card"><div class="competency-icon">⚡</div><div><h3>Quick, bold, and decisive</h3><p>Stay agile, flexible, and responsive to every customer need.</p></div></article><article class="competency-card"><div class="competency-icon">♟️</div><div><h3>Keep the competition guessing</h3><p>Adapt quickly, move with purpose, and outwork the competition.</p></div></article><article class="competency-card"><div class="competency-icon">🏁</div><div><h3>Go the extra mile</h3><p>Stretch our capabilities to satisfy and support customer needs.</p></div></article><article class="competency-card"><div class="competency-icon">🏆</div><div><h3>Be a champion</h3><p>Put our best foot forward and maintain a high standard of excellence.</p></div></article><article class="competency-card"><div class="competency-icon">🌐</div><div><h3>Utilize networks</h3><p>Build meaningful partnerships with stakeholders across the industry.</p></div></article><article class="competency-card"><div class="competency-icon">💼</div><div><h3>Act and think like a CEO</h3><p>Embody ownership, accountability, and an entrepreneurial spirit.</p></div></article><article class="competency-card"><div class="competency-icon">👥</div><div><h3>Think: TEAM</h3><p>Work as one unit to achieve our goals and serve our partners.</p></div></article><article class="competency-card"><div class="competency-icon">🐣</div><div><h3>Focus on end-users</h3><p>Help uplift and preserve the productivity of our industry partners.</p></div></article><article class="competency-card"><div class="competency-icon">🎉</div><div><h3>Have fun</h3><p>Celebrate wins and enjoy the opportunity to serve and learn.</p></div></article></div></section>',
        'Products' => '<h2>Products</h2><p>Browse Scuderia products by species and classification. Click a product to view its detailed product information page.</p>[ds_scuderia_product_tabs]',
        'Careers' => '<h2>Careers</h2><p>At Scuderia Marketing and Distribution Corporation, we strive to exceed expectations in everything we do, starting from the products and services we provide to the relationships we build with our partners which go beyond business.</p><p>We are looking for individuals who are driven to compete with the man in the mirror, who are committed to continuous learning and improvement, and who are passionate about being trailblazers in their chosen profession.</p><p>With us, you will work alongside colleagues who share your commitment to excellence. You will be empowered to take initiative and have the opportunity to make your mark on our customers, the Scuderia way.</p><p>If you are ready to join our family, we invite you to explore our job openings and create a positive impact on our partners. We look forward to hearing from you!</p>[ds_scuderia_careers_form]',
        'Contact Us' => '<h2>Contact Us</h2><p>Email: <a href="mailto:admin@scuderiaph.com">admin@scuderiaph.com</a></p><p>Phone: <a href="tel:+639228347984">+639228347984</a></p>',
    ];
    $ids = [];
    foreach ($pages as $title => $content) {
        $existing = get_page_by_title($title, OBJECT, 'page');
        if ($existing) { $ids[$title] = $existing->ID; continue; }
        $ids[$title] = wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>$title,'post_content'=>$content]);
    }
    if (!empty($ids['Home'])) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $ids['Home']);
    }
    ds_scuderia_seed_menu($ids);
    update_option('ds_scuderia_pages_seeded', 1);
}


function ds_scuderia_update_who_we_are_layout() {
    if (get_option('ds_scuderia_who_layout_version') === '1.6.0') { return; }
    $page = get_page_by_path('who-we-are');
    if (!$page) { $page = get_page_by_title('Who We Are', OBJECT, 'page'); }
    if (!$page) { return; }
    $content = '<section class="who-section"><h2>Who We Are</h2><div class="who-lead"><p>We are a company engaged in the distribution of branded products for swine, poultry, other livestock species, and crops. Established in 2003, the company markets high-quality, research-based products such as veterinary pharmaceuticals, feed additives, specialty chemicals, and farming equipment.</p><p>Among the company’s major suppliers are Farmabase of Brazil, XVet GmbH of Germany, Peruvian Pharmaceutical of Peru, Cima from Italy, and Aidmics of Taiwan.</p></div><div class="red-divider"></div><div class="mission-vision-grid"><article class="mv-card"><div class="mv-icon">🎯</div><h2>Mission</h2><p>To deliver effective, sustainable, and research-based products and services at reasonable prices; with excellent after-sales service to establish a loyal and satisfied customer base.</p></article><article class="mv-card"><div class="mv-icon">🚀</div><h2>Vision</h2><p>To become a leading partner of agricultural and food producers by providing best-in-class products and innovative services to drive the food security and well-being of our nation.</p></article></div>[ds_scuderia_history_timeline]<div class="name-inspiration"><h2>Inspiration Behind the Name</h2><p>The company rebranded to Scuderia as it was inspired by the sustained dominance of Scuderia Ferrari and Michael Schumacher in Formula 1.</p></div><h2>Core Competencies</h2><p class="core-intro">We make sure that everyone in our team embodies these values not only in the workplace, but also in our daily lives. We seek constant improvement and always nurture our Passion for Excellence.</p><div class="competency-grid"><article class="competency-card"><div class="competency-icon">🤝</div><div><h3>Be an active contributor</h3><p>Deliver meaningful contributions to our partners and the agricultural industry.</p></div></article><article class="competency-card"><div class="competency-icon">⚡</div><div><h3>Quick, bold, and decisive</h3><p>Stay agile, flexible, and responsive to every customer need.</p></div></article><article class="competency-card"><div class="competency-icon">♟️</div><div><h3>Keep the competition guessing</h3><p>Adapt quickly, move with purpose, and outwork the competition.</p></div></article><article class="competency-card"><div class="competency-icon">🏁</div><div><h3>Go the extra mile</h3><p>Stretch our capabilities to satisfy and support customer needs.</p></div></article><article class="competency-card"><div class="competency-icon">🏆</div><div><h3>Be a champion</h3><p>Put our best foot forward and maintain a high standard of excellence.</p></div></article><article class="competency-card"><div class="competency-icon">🌐</div><div><h3>Utilize networks</h3><p>Build meaningful partnerships with stakeholders across the industry.</p></div></article><article class="competency-card"><div class="competency-icon">💼</div><div><h3>Act and think like a CEO</h3><p>Embody ownership, accountability, and an entrepreneurial spirit.</p></div></article><article class="competency-card"><div class="competency-icon">👥</div><div><h3>Think: TEAM</h3><p>Work as one unit to achieve our goals and serve our partners.</p></div></article><article class="competency-card"><div class="competency-icon">🐣</div><div><h3>Focus on end-users</h3><p>Help uplift and preserve the productivity of our industry partners.</p></div></article><article class="competency-card"><div class="competency-icon">🎉</div><div><h3>Have fun</h3><p>Celebrate wins and enjoy the opportunity to serve and learn.</p></div></article></div></section>';
    wp_update_post([
        'ID' => $page->ID,
        'post_content' => $content,
    ]);
    update_option('ds_scuderia_who_layout_version', '1.6.0');
}


function ds_scuderia_update_home_editable_layout() {
    if (get_option('ds_scuderia_home_layout_version') === '1.5.0') { return; }
    $page_id = intval(get_option('page_on_front'));
    if (!$page_id) {
        $home = get_page_by_title('Home', OBJECT, 'page');
        $page_id = $home ? $home->ID : 0;
    }
    if (!$page_id) { return; }

    $content = '<section class="intro-section container two-col"><div><p class="eyebrow red">Quick, Bold, Decisive</p><h2>Direct importation and distribution of high-end agricultural products.</h2><p>We are a company engaged in the direct importation and distribution of high-end products related to helping agricultural producers achieve their goals related to lessening disease pressure, increasing biosecurity, improving efficiency, and enhancing the overall growth of their operations, among others. We also provide services related to these matters for our clients.</p></div><div class="feature-card-list"><div class="feature-card"><strong>Swine</strong><span>Pharmaceuticals, additives, equipment, and farm biosecurity.</span></div><div class="feature-card"><strong>Poultry</strong><span>Performance, health, and production support.</span></div><div class="feature-card"><strong>Aquaculture</strong><span>Digestive integrity, disease control, and water quality assurance.</span></div><div class="feature-card"><strong>Crop Nutrition</strong><span>Fertility, soil conditioning, and precision farming.</span></div><div class="feature-card"><strong>Swine Equipment</strong><span>Swine weighing scale, sperm analyzer, and precision tools.</span></div></div></section>[ds_scuderia_home_offerings]<section class="products-cta-band container"><div><p class="eyebrow red">Products & Services</p><h2>Research-based and high-performance products</h2><p>Browse Scuderia products by species and classification on the Products page.</p></div><a class="btn btn-primary" href="/products/">View Product Categories</a></section><section class="suppliers-section container"><p class="eyebrow red">Our Trusted Suppliers</p><h2>Trusted supplier network</h2><p>We bring you only the best possible products from these suppliers. We want to ensure great performance and reliability when addressing your concerns or helping you exceed your goals.</p><div class="supplier-grid"><div>Farmabase</div><div>XVet GmbH</div><div>Peruvian Pharmaceutical</div><div>Cima</div><div>Aidmics</div><div>ADM</div></div></section><section class="contact-band"><div class="container two-col"><div><p class="eyebrow">Contact Us</p><h2>Ready to discuss your farm or production requirements?</h2></div><div><p>Email: <a href="mailto:admin@scuderiaph.com">admin@scuderiaph.com</a></p><a class="btn btn-light" href="/contact-us/">Contact Us</a></div></div></section>';

    $current = get_post($page_id);
    if ($current && trim($current->post_content) === '') {
        wp_update_post(['ID' => $page_id, 'post_content' => $content]);
    } elseif ($current && strpos($current->post_content, 'ds_scuderia_home_offerings') === false) {
        $updated_content = $current->post_content;
        $needle = '</section><section class="products-cta-band container">';
        if (strpos($updated_content, $needle) !== false) {
            $updated_content = str_replace($needle, '</section>[ds_scuderia_home_offerings]<section class="products-cta-band container">', $updated_content);
        } else {
            $updated_content .= '[ds_scuderia_home_offerings]';
        }
        wp_update_post(['ID' => $page_id, 'post_content' => $updated_content]);
    }

    $hero_defaults = [
        '_ds_hero_eyebrow' => 'Passion for Excellence',
        '_ds_hero_heading' => 'Best-in-class products and innovative services for agricultural producers.',
        '_ds_hero_intro' => 'We help agricultural producers lessen disease pressure, increase biosecurity, improve efficiency, and enhance the overall growth of their operations.',
        '_ds_hero_button_text' => 'Find Out More',
        '_ds_hero_button_url' => home_url('/who-we-are/'),
    ];
    foreach ($hero_defaults as $key => $value) {
        if (!get_post_meta($page_id, $key, true)) { update_post_meta($page_id, $key, $value); }
    }
    update_option('ds_scuderia_home_layout_version', '1.5.0');
}


function ds_scuderia_update_contact_company_details() {
    if (get_option('ds_scuderia_contact_details_version') === '1.6.0') { return; }
    $page = get_page_by_path('contact-us');
    if (!$page) { $page = get_page_by_title('Contact Us', OBJECT, 'page'); }
    if ($page) {
        $content = '<h2>Contact Us</h2><p>Email: <a href="mailto:admin@scuderiaph.com">admin@scuderiaph.com</a></p><p>Phone: <a href="tel:+639228347984">+639228347984</a></p>';
        wp_update_post(['ID' => $page->ID, 'post_content' => $content]);
    }
    update_option('ds_scuderia_contact_details_version', '1.6.0');
}

function ds_scuderia_seed_menu($ids) {
    $menu_name = 'Scuderia Primary Menu';
    $menu = wp_get_nav_menu_object($menu_name);
    if (!$menu) { $menu_id = wp_create_nav_menu($menu_name); } else { $menu_id = $menu->term_id; }
    foreach (['Home','Who We Are','Products','Careers','Contact Us'] as $page_title) {
        if (empty($ids[$page_title])) { continue; }
        wp_update_nav_menu_item($menu_id, 0, [
            'menu-item-title' => $page_title === 'Who We Are' ? 'About Us' : $page_title,
            'menu-item-object' => 'page',
            'menu-item-object-id' => $ids[$page_title],
            'menu-item-type' => 'post_type',
            'menu-item-status' => 'publish',
        ]);
    }
    $locations = get_theme_mod('nav_menu_locations');
    $locations['primary'] = $menu_id;
    $locations['footer'] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
}
