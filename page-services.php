<?php
/* Template Name: Services */
get_header();
?>

<main id="main" class="services-page">
    <section class="page-hero services-hero has-background-video">
        <?php nasuno_background_video(); ?>
        <div class="container">
            <div class="eyebrow">OUR SERVICES</div>
            <h1>Business support for<br><span>what’s next.</span></h1>
            <p>Dependable people and practical support for the essential work behind your business.</p>
            <a class="text-link" href="#service-list">Explore our services ↓</a>
        </div>
    </section>

    <section class="container service-showcase" id="service-list" aria-label="Nasuno BPO services">
        <article class="service-feature service-modal-trigger" id="customer-service" tabindex="0" role="button" aria-haspopup="dialog" aria-controls="service-details-modal" aria-label="Learn more about Customer Service">
            <div class="service-feature-image"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/services/customer-service.png'); ?>" alt="Customer service professional providing attentive support" loading="lazy"><span class="service-image-tag">CUSTOMER EXPERIENCE</span></div>
            <div class="service-feature-card"><span class="service-number">01</span><div class="eyebrow">CUSTOMER EXPERIENCE</div><h2>Customer Service</h2><p>Give your customers helpful, timely support through the channels and workflows your business uses. Our professionals can assist with inquiries, routine requests, and issue resolution—helping you deliver a consistent experience while your internal team focuses on other priorities.</p><span class="service-learn">Explore this service <span>↗</span></span><p class="service-modal-expanded" hidden>Thoughtful customer care can make everyday interactions feel easier and more consistent. Nasuno can support the service tasks your team defines, using your approved guidance, tools, and escalation paths.</p><p class="service-modal-audience" hidden>Teams handling recurring customer questions, routine requests, or service follow-ups.</p><ul class="service-modal-points" hidden><li>Respond to common inquiries through agreed channels such as email, chat, or phone</li><li>Use your approved knowledge base, response guidance, and service workflows</li><li>Route exceptions and sensitive issues to the right contact</li><li>Record interaction notes and outcomes in your chosen system</li><li>Follow up on open requests according to your process</li></ul></div>
        </article>

        <article class="service-feature service-modal-trigger" id="sales-representatives" tabindex="0" role="button" aria-haspopup="dialog" aria-controls="service-details-modal" aria-label="Learn more about Sales Representatives">
            <div class="service-feature-image"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/services/sales-representatives.png'); ?>" alt="Business professionals building a client relationship" loading="lazy"><span class="service-image-tag">SALES SUPPORT</span></div>
            <div class="service-feature-card"><span class="service-number">02</span><div class="eyebrow">SALES SUPPORT</div><h2>Sales Representatives</h2><p>Extend your sales capacity with support for inbound inquiries and outbound outreach. Our representatives can help engage prospects, follow up on opportunities, and support your sales process, giving your team more time for qualified conversations.</p><span class="service-learn">Explore this service <span>↗</span></span><p class="service-modal-expanded" hidden>Give your sales team more room for high-value conversations with practical help across agreed parts of the sales journey. Outreach, follow-up, and record keeping can be shaped around your audience, scripts, and process.</p><p class="service-modal-audience" hidden>Businesses that want help responding to inquiries, following up with prospects, or keeping sales activity organized.</p><ul class="service-modal-points" hidden><li>Respond to inbound inquiries and direct prospects to the next step</li><li>Conduct outbound outreach using approved lists and messaging</li><li>Follow up on open opportunities using your cadence and guidelines</li><li>Update CRM records with agreed notes and activity details</li><li>Support appointment setting or lead qualification when included in scope</li></ul></div>
        </article>

        <article class="service-feature service-modal-trigger" id="data-entry" tabindex="0" role="button" aria-haspopup="dialog" aria-controls="service-details-modal" aria-label="Learn more about Data Entry">
            <div class="service-feature-image"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/services/data-entry.png'); ?>" alt="Business data organized in a spreadsheet" loading="lazy"><span class="service-image-tag">BUSINESS OPERATIONS</span></div>
            <div class="service-feature-card"><span class="service-number">03</span><div class="eyebrow">BUSINESS OPERATIONS</div><h2>Data Entry</h2><p>Keep business records organized and current with careful data entry support. From updating databases to processing routine information, our team helps reduce administrative workload and gives your staff more time for specialized work.</p><span class="service-learn">Explore this service <span>↗</span></span><p class="service-modal-expanded" hidden>Accurate records help teams make better use of the information they already have. We can take on recurring data tasks using the structure, field definitions, and review steps agreed with your team.</p><p class="service-modal-audience" hidden>Teams with recurring record updates, document processing, or administrative data backlogs.</p><ul class="service-modal-points" hidden><li>Enter and update information in spreadsheets, CRMs, or other agreed systems</li><li>Transfer information from approved documents into structured records</li><li>Check for missing fields or duplicates using your defined rules</li><li>Organize and categorize records consistently</li><li>Support recurring data queues and routine administrative work</li></ul></div>
        </article>

        <article class="service-feature service-modal-trigger" id="lead-generation" tabindex="0" role="button" aria-haspopup="dialog" aria-controls="service-details-modal" aria-label="Learn more about Lead Generation">
            <div class="service-feature-image"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/services/lead-generation.png'); ?>" alt="Lead generation planning and prospect development illustration" loading="lazy"><span class="service-image-tag">PIPELINE DEVELOPMENT</span></div>
            <div class="service-feature-card"><span class="service-number">04</span><div class="eyebrow">PIPELINE DEVELOPMENT</div><h2>Lead Generation</h2><p>Support your sales pipeline with research and lead generation assistance. Our specialists can help identify potential prospects, organize lead information, and prepare lists for follow-up—so your sales team can focus on building relationships.</p><span class="service-learn">Explore this service <span>↗</span></span><p class="service-modal-expanded" hidden>Build a clearer starting point for sales conversations with organized prospect research. We can work from your target profile and qualification criteria, then prepare findings in a format your team can review and use.</p><p class="service-modal-audience" hidden>Sales teams that need structured research and organized prospect information for follow-up.</p><ul class="service-modal-points" hidden><li>Research organizations and prospects against your agreed profile</li><li>Collect relevant business details from approved sources</li><li>Organize and standardize prospect records for review</li><li>Apply your qualification criteria and capture source notes</li><li>Prepare lists for your team’s next outreach step</li></ul></div>
        </article>
    </section>

    <div class="service-modal" id="service-details-modal" hidden role="dialog" aria-modal="true" aria-labelledby="service-modal-title" aria-describedby="service-modal-description">
        <div class="service-modal-panel">
            <button class="service-modal-close" type="button" aria-label="Close service details">×</button>
            <div class="service-modal-image"><img src="" alt=""></div>
            <div class="service-modal-content"><div class="eyebrow" id="service-modal-eyebrow"></div><h2 id="service-modal-title"></h2><p id="service-modal-description"></p><p class="service-modal-audience" id="service-modal-audience"></p><h3>Support can include</h3><ul id="service-modal-list"></ul><div class="service-modal-note"><span aria-hidden="true">✳</span><p><strong>Shaped around your workflow</strong><br>We agree on scope, tools, priorities, and handoffs together before work begins.</p></div><a class="button" href="<?php echo esc_url(nasuno_page_url('contact-us')); ?>">Discuss this service ↗</a></div>
        </div>
    </div>

    <section class="cta-band">
        <div class="container cta-inner"><div><div class="eyebrow">HAVE A PROJECT IN MIND?</div><h2>Let’s build the right<br>support for you.</h2><p>Tell us what your business needs. We’ll explore a solution that fits.</p></div><a class="button" href="<?php echo esc_url(nasuno_page_url('contact-us')); ?>">Get a Free Quote ↗</a></div>
    </section>
</main>

<?php get_footer(); ?>

