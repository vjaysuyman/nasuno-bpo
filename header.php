<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
        (function(){try{var saved=localStorage.getItem('nasuno-color-mode');var dark=saved==='dark'||(saved!=='light'&&window.matchMedia('(prefers-color-scheme: dark)').matches);if(dark)document.documentElement.classList.add('nasuno-dark');}catch(e){}}());
    </script>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main">Skip to content</a>

<?php $about_nav_active = is_page(['about-us', 'mission-vision', 'core-values', 'our-workspace', 'visit-us']); ?>
<?php $services_nav_active = is_page(['services', 'customer-service', 'sales-representatives', 'data-entry', 'lead-generation']); ?>
<?php $why_nav_active = is_page(['why-choose-us', 'why-nasuno', 'our-strengths', 'how-it-works', 'partnership-promise', 'faqs']); ?>

<header class="site-header" id="site-header">
    <div class="container header-inner">
        <a class="header-brand-image" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Nasuno BPO home">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/nasuno-logo.png'); ?>" alt="Nasuno BPO OPC" width="320" height="190">
        </a>
        
        <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="primary-navigation">
            <span></span>
            <span></span>
            <span></span>
            <em class="screen-reader-text">Toggle menu</em>
        </button>
        
        <nav id="primary-navigation" class="primary-navigation" aria-label="Primary navigation">
            <ul class="nav-list">
                <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                <li class="menu-item-has-children about-menu-item">
                    <button class="nav-dropdown-toggle desktop-mega-toggle<?php echo $about_nav_active ? ' is-current' : ''; ?>" type="button" data-menu-toggle="about" aria-expanded="false" aria-controls="about-submenu mega-menu"<?php echo $about_nav_active ? ' aria-current="page"' : ''; ?>>About Us <span class="nav-caret" aria-hidden="true"></span></button>
                    <ul class="sub-menu" id="about-submenu">
                        <li><a href="<?php echo esc_url(nasuno_page_url('about-us') . '#about-overview'); ?>">About overview</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('mission-vision')); ?>">Mission &amp; vision</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('core-values')); ?>">Core values</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('our-workspace')); ?>">Our workspace</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('visit-us')); ?>">Visit us</a></li>
                    </ul>
                </li>
                <li class="menu-item-has-children services-menu-item">
                    <button class="nav-dropdown-toggle desktop-mega-toggle<?php echo $services_nav_active ? ' is-current' : ''; ?>" type="button" data-menu-toggle="services" aria-expanded="false" aria-controls="services-submenu mega-menu"<?php echo $services_nav_active ? ' aria-current="page"' : ''; ?>>Services <span class="nav-caret" aria-hidden="true"></span></button>
                    <ul class="sub-menu" id="services-submenu">
                        <li><a href="<?php echo esc_url(nasuno_page_url('services') . '#service-list'); ?>">All services</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('customer-service')); ?>">Customer Service</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('sales-representatives')); ?>">Sales Representatives</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('data-entry')); ?>">Data Entry</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('lead-generation')); ?>">Lead Generation</a></li>
                    </ul>
                </li>
                <li class="menu-item-has-children why-menu-item">
                    <button class="nav-dropdown-toggle desktop-mega-toggle<?php echo $why_nav_active ? ' is-current' : ''; ?>" type="button" data-menu-toggle="why" aria-expanded="false" aria-controls="why-submenu mega-menu"<?php echo $why_nav_active ? ' aria-current="page"' : ''; ?>>Why Choose Us <span class="nav-caret" aria-hidden="true"></span></button>
                    <ul class="sub-menu" id="why-submenu">
                        <li><a href="<?php echo esc_url(nasuno_page_url('why-nasuno')); ?>">Why Nasuno</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('our-strengths')); ?>">Our strengths</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('how-it-works')); ?>">How it works</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('partnership-promise')); ?>">Our partnership promise</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('faqs')); ?>">FAQs</a></li>
                    </ul>
                </li>
                <li><a href="<?php echo esc_url(nasuno_page_url('contact-us')); ?>">Contact Us</a></li>
            </ul>
            <button id="theme-toggle" class="theme-toggle" type="button" role="switch" aria-checked="false" aria-label="Dark mode">
                <span class="theme-switch-track" aria-hidden="true"><span class="theme-switch-thumb"></span></span>
                <span class="theme-toggle-label">Dark mode</span>
            </button>
            <a class="button button-small header-cta" href="<?php echo esc_url(nasuno_page_url('contact-us')); ?>">Get a Free Quote ↗</a>
        </nav>
    </div>

    <div id="mega-menu" class="mega-menu" aria-hidden="true">
        <section class="mega-panel" data-menu-panel="about" aria-label="About Nasuno" aria-hidden="true">
            <div class="mega-menu-inner">
                <div class="mega-column mega-explore">
                    <p class="mega-kicker">Explore About Us</p>
                    <ul class="mega-link-list">
                        <li><a href="<?php echo esc_url(nasuno_page_url('about-us') . '#about-overview'); ?>">About overview</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('mission-vision')); ?>">Mission &amp; vision</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('core-values')); ?>">Core values</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('our-workspace')); ?>">Our workspace</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('visit-us')); ?>">Visit us</a></li>
                    </ul>
                </div>
                <div class="mega-column">
                    <p class="mega-kicker">Our purpose</p>
                    <h2>People first.<br><span>Progress together.</span></h2>
                    <p>Meet the people, principles, and practical support behind Nasuno BPO OPC.</p>
                </div>
                <div class="mega-feature">
                    <p class="mega-kicker">Rooted in the Philippines</p>
                    <p>A thoughtful outsourcing partner for teams that value clear communication and dependable work.</p>
                    <a href="<?php echo esc_url(nasuno_page_url('contact-us')); ?>">Start a conversation <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>

        <section class="mega-panel" data-menu-panel="services" aria-label="Nasuno services" aria-hidden="true">
            <div class="mega-menu-inner">
                <div class="mega-column">
                    <p class="mega-kicker">Explore services</p>
                    <h2>Flexible support<br>for the work ahead.</h2>
                    <p>Practical help shaped around your workflow, customers, and goals.</p>
                </div>
                <div class="mega-column">
                    <p class="mega-kicker">Customer &amp; sales</p>
                    <ul class="mega-link-list">
                        <li><a href="<?php echo esc_url(nasuno_page_url('customer-service')); ?>">Customer Service</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('sales-representatives')); ?>">Sales Representatives</a></li>
                    </ul>
                </div>
                <div class="mega-column">
                    <p class="mega-kicker">Operations &amp; growth</p>
                    <ul class="mega-link-list">
                        <li><a href="<?php echo esc_url(nasuno_page_url('data-entry')); ?>">Data Entry</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('lead-generation')); ?>">Lead Generation</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('services') . '#service-list'); ?>">View all services <span aria-hidden="true">→</span></a></li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="mega-panel" data-menu-panel="why" aria-label="Why choose Nasuno" aria-hidden="true">
            <div class="mega-menu-inner">
                <div class="mega-column">
                    <p class="mega-kicker">Why Nasuno</p>
                    <h2>Support that fits<br><span>the way you work.</span></h2>
                    <p>A strong outsourcing relationship starts with understanding your business.</p>
                </div>
                <div class="mega-column">
                    <p class="mega-kicker">Our approach</p>
                    <ul class="mega-link-list">
                        <li><a href="<?php echo esc_url(nasuno_page_url('why-nasuno')); ?>">Why Nasuno</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('our-strengths')); ?>">Our strengths</a></li>
                        <li><a href="<?php echo esc_url(nasuno_page_url('how-it-works')); ?>">How it works</a></li>
                    </ul>
                </div>
                <div class="mega-feature">
                    <p class="mega-kicker">A clear way to begin</p>
                    <p>We learn about your workflow, align on a practical plan, and stay connected as your priorities change.</p>
                    <a href="<?php echo esc_url(nasuno_page_url('faqs')); ?>">Read common questions <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>
    </div>
</header>
<button id="menu-backdrop" class="menu-backdrop" type="button" aria-label="Close navigation menu" aria-hidden="true" tabindex="-1"></button>

