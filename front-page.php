<?php get_header(); ?>

<main id="main">
    <section class="hero has-background-video">
        <?php nasuno_background_video(); ?>
        <div class="container hero-grid hero-copy">
            <div class="hero-copy-inner">
                <div class="eyebrow"><i></i> BUSINESS PROCESS OUTSOURCING · PHILIPPINES</div>
                <h1>Your Global<br>Outsourcing <span>Partner.</span></h1>
                <p class="hero-lead">Scalable, reliable, and cost-efficient business support to help you serve customers, grow sales, and keep your team focused on what matters most.</p>
                <div class="hero-actions">
                    <a class="button" href="<?php echo esc_url(nasuno_page_url('contact-us')); ?>">Get a Free Quote ↗</a>
                    <a class="text-link" href="<?php echo esc_url(nasuno_page_url('services')); ?>">Explore our services →</a>
                </div>
                <p class="hero-proof">✓ &nbsp; Dedicated support. Built around your business.</p>
            </div>
        </div>
    </section>

    <section class="section-pad home-services">
        <div class="container">
            <div class="section-heading">
                <div>
                    <div class="eyebrow">WHAT WE DO</div>
                    <h2>Business support<br>that moves you <span>forward.</span></h2>
                </div>
                <p>From customer conversations to accurate data handling, we provide dependable support for the work that keeps your business moving.</p>
            </div>
            <div class="service-grid home-service-grid">
                <a class="service-card home-service-card" href="<?php echo esc_url(nasuno_page_url('services') . '#customer-service'); ?>">
                    <small>01 / SUPPORT</small><i>◌</i>
                    <h3>Customer Service</h3>
                    <p>Helpful, professional care that strengthens relationships and gives your team room to focus.</p>
                </a>
                <a class="service-card home-service-card featured" href="<?php echo esc_url(nasuno_page_url('services') . '#sales-representatives'); ?>">
                    <span class="service-featured-tag">FEATURED</span><small>02 / SALES</small><i>↗</i>
                    <h3>Sales Representatives</h3>
                    <p>Inbound and outbound sales support to connect with prospects and extend your team’s reach.</p>
                </a>
                <a class="service-card home-service-card" href="<?php echo esc_url(nasuno_page_url('services') . '#data-entry'); ?>">
                    <small>03 / OPERATIONS</small><i>▤</i>
                    <h3>Data Entry</h3>
                    <p>Accurate, organized information handling that helps your business keep reliable records.</p>
                </a>
                <a class="service-card home-service-card" href="<?php echo esc_url(nasuno_page_url('services') . '#lead-generation'); ?>">
                    <small>04 / GROWTH</small><i>⌕</i>
                    <h3>Lead Generation</h3>
                    <p>Research and lead support that helps your sales team find new opportunities.</p>
                </a>
            </div>
            <p class="section-link"><a class="text-link" href="<?php echo esc_url(nasuno_page_url('services')); ?>">View all services →</a></p>
        </div>
    </section>

    <section class="about-band section-pad" id="about">
    <div class="container about-grid">
        <div class="about-visual">
            <div class="about-monogram">N<span>.</span></div>
            <div class="about-visual-note"><span>PEOPLE FIRST</span><b>Thoughtful support.<br>Meaningful progress.</b></div>
            <div class="about-location">
                ● &nbsp; MANDAUE CITY<br>
                <b>PHILIPPINES</b>
            </div>
        </div>

        <div>
            <div class="eyebrow">ABOUT NASUNO BPO OPC</div>
            <h2>Global ambition.<br><span>Personal partnership.</span></h2>

            <p>
                Nasuno BPO OPC is a Philippines-based business process outsourcing and consulting company. We help growing businesses take care of essential work with dependable, flexible support—so their people can focus on customers, strategy, and the next opportunity.
            </p>
            <div class="about-principles">
                <article><i class="principle-icon" aria-hidden="true">↗</i><div><span>OUR MISSION</span><p>Make reliable business support accessible through capable people, clear communication, and practical partnerships.</p></div></article>
                <article><i class="principle-icon" aria-hidden="true">◎</i><div><span>OUR VISION</span><p>Help businesses grow with confidence while creating meaningful opportunities for Filipino professionals.</p></div></article>
            </div>
            <div class="values-row" aria-label="Our core values"><span>Integrity</span><span>Empathy</span><span>Ownership</span><span>Continuous growth</span></div>
            <p class="about-location-copy"><strong>Rooted in the Philippines.</strong> Serving businesses with a global outlook. Our team builds around your workflow, goals, and customer experience.</p>

                <a class="text-link" href="<?php echo esc_url(nasuno_page_url('about-us')); ?>">
                Learn more about Nasuno →
            </a>
        </div>
    </div>
</section>

    <section class="section-pad why-nasuno-section">
        <div class="container">
            <div class="section-heading">
                <div>
                    <div class="eyebrow">WHY NASUNO</div>
                    <h2>Support that fits<br>the way you <span>work.</span></h2>
                </div>
                <p>A strong outsourcing relationship starts with understanding your business. We bring focus, flexibility, and care to every engagement.</p>
            </div>
            <div class="benefit-grid">
                <article>
                    <i>₱</i>
                    <h3>Cost-conscious</h3>
                    <p>Practical support designed to help manage operating costs.</p>
                </article>
                <article>
                    <i>↗</i>
                    <h3>Flexible capacity</h3>
                    <p>Support that adapts as your workload and priorities change.</p>
                </article>
                <article>
                    <i>◎</i>
                    <h3>Dedicated people</h3>
                    <p>Professionals focused on accuracy, service, and communication.</p>
                </article>
                <article>
                    <i>✓</i>
                    <h3>Reliable partnership</h3>
                    <p>A responsive team committed to your processes and goals.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="container cta-inner">
            <div>
                <div class="eyebrow">LET’S GET STARTED</div>
                <h2>Ready to find the<br>right support?</h2>
                <p>Tell us what your business needs. Let’s explore a solution that fits.</p>
            </div>
            <a class="button" href="<?php echo esc_url(nasuno_page_url('contact-us')); ?>">Get a Free Quote ↗</a>
        </div>
    </section>
</main>

<?php get_footer(); ?>

