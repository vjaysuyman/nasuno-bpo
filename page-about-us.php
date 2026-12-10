<?php get_header(); ?>

<main id="main" class="about-page">
    <section class="page-hero about-page-hero has-background-video" id="about-overview">
        <?php nasuno_background_video(); ?>
        <div class="container about-hero-grid">
            <div class="about-hero-copy">
                <div class="eyebrow">NASUNO BPO OPC · PHILIPPINES</div>
                <h1>People behind<br><span>your progress.</span></h1>
                <p>Nasuno BPO OPC helps businesses take care of essential work with dependable, flexible support—so their teams can focus on customers, strategy, and what comes next.</p>
                <a class="button" href="<?php echo esc_url(nasuno_page_url('contact-us')); ?>">Talk to Our Team ↗</a>
            </div>
        </div>
    </section>

    <section class="container about-impact" aria-label="Nasuno at a glance">
        <article><b>04</b><span>Core service areas</span><small>Customer service, sales, data, and lead generation</small></article>
        <article><b>PH</b><span>Based in the Philippines</span><small>Local talent with a global outlook</small></article>
        <article><b>FLEX</b><span>Flexible support</span><small>Shaped around your workflows and priorities</small></article>
    </section>

    <section class="about-values-section" id="about-values">
        <div class="container">
            <div class="about-section-heading"><div><div class="eyebrow">WHAT GUIDES US</div><h2>Good work, grounded<br><span>in strong values.</span></h2></div><p>These principles guide how we work with clients, support teammates, and care for every customer interaction.</p></div>
            <div class="about-values-grid">
                <article><span class="about-value-icon">◇</span><small>01</small><h3>Integrity</h3><p>We act honestly, handle information with care, and follow through on our commitments.</p></article>
                <article><span class="about-value-icon">✦</span><small>02</small><h3>Excellence</h3><p>We take pride in accurate, thoughtful work and keep looking for ways to improve.</p></article>
                <article><span class="about-value-icon">↗</span><small>03</small><h3>Partnership</h3><p>We listen closely, communicate clearly, and work toward shared goals.</p></article>
                <article><span class="about-value-icon">✳</span><small>04</small><h3>Innovation</h3><p>We stay curious and welcome better ways to make business support more useful.</p></article>
            </div>
        </div>
    </section>

    <section class="container about-purpose-section" id="about-purpose">
        <div class="about-section-heading"><div><div class="eyebrow">OUR PURPOSE</div><h2>A clear direction.<br><span>A shared future.</span></h2></div><p>Our mission and vision shape the partnerships we build and the opportunities we create.</p></div>
        <div class="about-purpose-grid">
            <article><span class="purpose-icon">↗</span><div class="eyebrow">OUR MISSION</div><h3>Make dependable support accessible.</h3><p>Make dependable business support accessible through capable people, clear communication, and practical partnerships.</p></article>
            <article><span class="purpose-icon">◎</span><div class="eyebrow">OUR VISION</div><h3>Growth with confidence and opportunity.</h3><p>Help businesses grow with confidence while creating meaningful opportunities for Filipino professionals.</p></article>
        </div>
    </section>

    <section class="about-workspace-section" id="about-workspace">
        <div class="container">
            <div class="about-section-heading"><div><div class="eyebrow">WHERE WE WORK</div><h2>A focused place<br><span>to do great work.</span></h2></div><p>Our office at ADG I.T. Center brings the team together in a dedicated workspace for collaboration and day-to-day business support.</p></div>
            <figure class="about-workspace-photo"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/about-workspace.jpg'); ?>" alt="Nasuno BPO office workspace at ADG I.T. Center" loading="lazy" width="1400" height="1050"><span>OUR WORKSPACE · MANDAUE CITY</span></figure>
        </div>
    </section>

    <section class="container about-visit-section" id="about-visit">
        <figure class="about-visit-photo"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/about-building.jpg'); ?>" alt="ADG I.T. Center exterior in Mandaue City" loading="lazy" width="668" height="668"></figure>
        <div class="about-visit-copy"><div class="visit-mark">⌖</div><div><div class="eyebrow">VISIT US</div><h2>Find us in Mandaue City.</h2><address>7th Floor, ADG I.T. Center<br>Lopez Jaena St., Mandaue City<br>Philippines, 6014</address><a class="contact-map-link map-modal-trigger" href="#office-map-modal" data-map-modal>View address on map ↗</a><p class="about-direct-email"><a href="mailto:mlp@nasunobponbi.com">mlp@nasunobponbi.com</a></p></div></div>
    </section>

    <section class="cta-band about-cta">
        <div class="container cta-inner"><div><div class="eyebrow">READY FOR WHAT’S NEXT?</div><h2>Ready to scale your business<br>with a trusted partner?</h2><p>Let’s talk about the support that fits your goals.</p></div><a class="button" href="<?php echo esc_url(nasuno_page_url('contact-us')); ?>">Get a Free Quote ↗</a></div>
    </section>
</main>

<?php get_footer(); ?>

