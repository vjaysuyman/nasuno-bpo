<?php
if (!defined('ABSPATH')) exit;

function nasuno_setup() {
    add_theme_support('title-tag');
    add_theme_support('custom-logo', ['height' => 90, 'width' => 320, 'flex-width' => true]);
    add_theme_support('html5', ['search-form', 'comment-form', 'gallery', 'caption', 'style', 'script']);
    register_nav_menus(['primary' => __('Primary Menu', 'nasuno-bpo')]);
}
add_action('after_setup_theme', 'nasuno_setup');

function nasuno_assets() {
    wp_enqueue_style('nasuno-style', get_stylesheet_uri(), [], '4.0');
    wp_enqueue_style('nasuno-main', get_template_directory_uri() . '/assets/css/main.css', ['nasuno-style'], '5.1');
    wp_enqueue_script('nasuno-main', get_template_directory_uri() . '/assets/js/main.js', [], '4.3', true);
}
add_action('wp_enqueue_scripts', 'nasuno_assets');

function nasuno_tailwind_page_assets() {
    if (!is_page(['mission-vision', 'core-values', 'our-workspace', 'visit-us', 'customer-service', 'sales-representatives', 'data-entry', 'lead-generation', 'why-nasuno', 'our-strengths', 'how-it-works', 'partnership-promise', 'faqs'])) return;

    wp_enqueue_script('nasuno-tailwind-cdn', 'https://cdn.tailwindcss.com', [], null, false);
    wp_add_inline_script('nasuno-tailwind-cdn', 'tailwind.config = { corePlugins: { preflight: false }, theme: { extend: { colors: { nasuno: { green: "#168332", bright: "#39d353", soft: "#f1f8f2", ink: "#111411" } } } } };', 'before');
}
add_action('wp_enqueue_scripts', 'nasuno_tailwind_page_assets', 20);

function nasuno_page_url($slug) {
    $page = get_page_by_path(sanitize_title($slug));
    if ($page) return get_permalink($page->ID);
    return home_url('/' . trim($slug, '/') . '/');
}

function nasuno_background_video() {
    $base = get_template_directory_uri();
    echo '<video class="ambient-background-video" muted loop playsinline preload="none" poster="' . esc_url($base . '/assets/images/about-building.jpg') . '" aria-hidden="true" tabindex="-1"><source data-src="' . esc_url($base . '/assets/videos/nasuno-background.mp4') . '" type="video/mp4"></video>';
}

function nasuno_seo_plugin_active() {
    return defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('SEOPRESS_VERSION') || defined('AIOSEO_VERSION') || defined('THE_SEO_FRAMEWORK_VERSION');
}

function nasuno_site_metadata() {
    if (is_admin() || nasuno_seo_plugin_active()) return;
    $descriptions = [
        'home' => 'Nasuno BPO OPC provides flexible business support from the Philippines, including customer service, sales support, data entry, and lead generation.',
        'about-us' => 'Meet Nasuno BPO OPC, a Philippines-based business support partner focused on dependable service, clear communication, and practical collaboration.',
        'services' => 'Explore Nasuno BPO services: customer service, sales representatives, data entry, and lead generation support shaped around your workflows.',
        'why-choose-us' => 'Learn how Nasuno BPO builds flexible, people-first business support through clear communication and a practical partnership process.',
        'contact-us' => 'Contact Nasuno BPO OPC to discuss customer service, sales, data entry, or lead generation support for your business.',
        'mission-vision' => 'Discover the mission and vision guiding Nasuno BPO OPC’s dependable, people-first business support.',
        'core-values' => 'Learn about the integrity, excellence, partnership, and curiosity that guide how Nasuno BPO works.',
        'our-workspace' => 'Take a look at Nasuno BPO OPC’s workspace at ADG I.T. Center in Mandaue City, Philippines.',
        'visit-us' => 'Find Nasuno BPO OPC at ADG I.T. Center in Mandaue City and get directions to our office.',
        'customer-service' => 'Explore Nasuno BPO customer service support for inquiries, routine requests, issue resolution, and follow-up.',
        'sales-representatives' => 'Explore flexible sales representative support for inquiries, prospect outreach, follow-up, and sales records.',
        'data-entry' => 'Learn about Nasuno BPO data entry support for accurate, organized, and current business records.',
        'lead-generation' => 'Explore prospect research and lead generation support shaped around your target customer profile.',
        'why-nasuno' => 'Learn about Nasuno BPO’s people-first, flexible approach to dependable business support.',
        'our-strengths' => 'Discover the practical strengths behind the Nasuno BPO partnership approach.',
        'how-it-works' => 'See how Nasuno BPO aligns on your needs, onboards thoughtfully, and provides ongoing support.',
        'partnership-promise' => 'Learn what a clear, dependable, and thoughtful partnership with Nasuno BPO means.',
        'faqs' => 'Find answers to common questions about Nasuno BPO services, onboarding, and partnership.'
    ];
    $page_key = is_front_page() ? 'home' : (is_page() ? get_post_field('post_name', get_queried_object_id()) : '');
    if (!$page_key || !isset($descriptions[$page_key])) return;

    $title = wp_get_document_title();
    $url = is_front_page() ? home_url('/') : get_permalink(get_queried_object_id());
    $description = $descriptions[$page_key];
    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";

    if (!is_front_page()) return;
    $base = get_template_directory_uri();
    $organization = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'Nasuno BPO OPC',
        'url' => home_url('/'),
        'logo' => $base . '/assets/images/nasuno-logo.png',
        'email' => 'mlp@nasunobponbi.com',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => '7th Floor, ADG IT Center, Lopez Jaena St.',
            'addressLocality' => 'Mandaue City',
            'addressRegion' => 'Cebu',
            'postalCode' => '6014',
            'addressCountry' => 'PH'
        ],
        'sameAs' => ['https://www.facebook.com/profile.php?id=61587205171971&sk=photos']
    ];
    echo '<script type="application/ld+json">' . wp_json_encode($organization, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}
add_action('wp_head', 'nasuno_site_metadata', 2);

function nasuno_menu_fallback() {
    echo '<ul class="nav-list">';
    foreach (get_pages() as $p) {
        echo '<li><a href="' . esc_url(get_permalink($p->ID)) . '">' . esc_html($p->post_title) . '</a></li>';
    }
    echo '</ul>';
}

function nasuno_submit() {
    if (!isset($_POST['nasuno_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nasuno_nonce'])), 'nasuno_contact')) {
        wp_die('Could not verify request.');
    }
    
    $n = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $e = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $c = sanitize_text_field(wp_unslash($_POST['company'] ?? ''));
    $s = sanitize_text_field(wp_unslash($_POST['service'] ?? ''));
    $m = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));

    // Silently discard automated submissions caught by the off-screen honeypot.
    if (!empty($_POST['website'])) {
        wp_safe_redirect(add_query_arg('sent', 'yes', nasuno_page_url('contact-us')));
        exit;
    }
    
    if (!$n || strlen($n) > 120 || !is_email($e) || !$m || strlen($m) > 5000) {
        wp_safe_redirect(add_query_arg('sent', 'invalid', nasuno_page_url('contact-us')));
        exit;
    }
    
    $ok = wp_mail(
        'mlp@nasunobponbi.com',
        'Website inquiry from ' . $n,
        "Name: $n\nEmail: $e\nCompany: $c\nService: $s\n\n$m",
        ['Reply-To: ' . $n . ' <' . $e . '>']
    );
    
    wp_safe_redirect(add_query_arg('sent', $ok ? 'yes' : 'error', nasuno_page_url('contact-us')));
    exit;
}
add_action('admin_post_nasuno_contact', 'nasuno_submit');
add_action('admin_post_nopriv_nasuno_contact', 'nasuno_submit');

function nasuno_starter_pages() {
    $pages = [
        'Home' => 'front-page.php',
        'About Us' => '',
        'Mission & Vision' => '',
        'Core Values' => '',
        'Our Workspace' => '',
        'Visit Us' => '',
        'Services' => 'page-services.php',
        'Customer Service' => '',
        'Sales Representatives' => '',
        'Data Entry' => '',
        'Lead Generation' => '',
        'Why Choose Us' => '',
        'Why Nasuno' => '',
        'Our Strengths' => '',
        'How It Works' => '',
        'Partnership Promise' => '',
        'FAQs' => '',
        'Contact Us' => 'page-contact.php'
    ];
    
    foreach ($pages as $title => $template) {
        $slug = sanitize_title($title);
        $p = get_page_by_path($slug);
        
        if (!$p) {
            $content = '';
            if ($title === 'About Us') {
                $content = '<p>Nasuno BPO OPC is a business process outsourcing and consulting agency based in Mandaue City, Cebu, Philippines. We partner with businesses seeking dependable, flexible support for essential operations.</p><h2>Our approach</h2><p>We take time to understand your workflow and goals, then shape business support around the work that matters most to your team.</p>';
            }
            if ($title === 'Why Choose Us') {
                $content = '<p>We combine practical business support with a partnership mindset, helping international clients extend their capabilities with confidence.</p><ul><li>Cost-conscious support for essential business tasks</li><li>Flexible capacity for changing workloads</li><li>Dedicated professionals focused on accuracy and service</li><li>Responsive communication and dependable partnership</li></ul>';
            }
            
            $id = wp_insert_post([
                'post_title' => $title,
                'post_name' => $slug,
                'post_status' => 'publish',
                'post_type' => 'page',
                'post_content' => $content
            ]);
            
            if ($id && $template) {
                update_post_meta($id, '_wp_page_template', $template);
            }
        }
    }
    
    $home = get_page_by_path('home');
    if ($home) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $home->ID);
    }
    
    if (!get_option('nasuno_seeded')) {
        $menu = wp_get_nav_menu_object('Main Menu');
        $id = $menu ? $menu->term_id : wp_create_nav_menu('Main Menu');
        
        if (!is_wp_error($id)) {
            foreach (get_pages() as $p) {
                wp_update_nav_menu_item($id, 0, [
                    'menu-item-object' => 'page',
                    'menu-item-object-id' => $p->ID,
                    'menu-item-type' => 'post_type',
                    'menu-item-status' => 'publish'
                ]);
            }
            $loc = get_theme_mod('nav_menu_locations', []);
            $loc['primary'] = $id;
            set_theme_mod('nav_menu_locations', $loc);
        }
        update_option('nasuno_seeded', 1);
    }
}
add_action('after_switch_theme', 'nasuno_starter_pages');


























