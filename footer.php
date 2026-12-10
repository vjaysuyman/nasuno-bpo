<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand-column">
            <a class="footer-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Nasuno BPO home">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/nasuno-logo.png'); ?>" alt="Nasuno BPO OPC" width="320" height="190">
            </a>
            <p>Your Global Outsourcing Partner.<br>Business support built around your goals.</p>
        </div>
        <div>
            <h3>Explore</h3>
            <a href="<?php echo esc_url(nasuno_page_url('about-us')); ?>">About Us</a>
            <a href="<?php echo esc_url(nasuno_page_url('services')); ?>">Services</a>
            <a href="<?php echo esc_url(nasuno_page_url('why-choose-us')); ?>">Why Choose Us</a>
            <?php if (get_privacy_policy_url()) : ?><a href="<?php echo esc_url(get_privacy_policy_url()); ?>">Privacy Policy</a><?php endif; ?>
        </div>
        <div>
            <h3>Get in touch</h3>
            <address>7th Floor, ADG IT Center<br>Lopez Jaena St., Mandaue City<br>Philippines, 6014</address>
            <a class="footer-map-link map-modal-trigger" href="#office-map-modal" data-map-modal>View on map ↗</a>
            <a href="mailto:mlp@nasunobponbi.com">mlp@nasunobponbi.com</a>
            <div class="footer-social">
                <h3>Follow us</h3>
                <a class="social-link" href="https://www.facebook.com/profile.php?id=61587205171971&amp;sk=photos" target="_blank" rel="noopener noreferrer" aria-label="Visit Nasuno BPO on Facebook">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 21v-8.2h2.8l.4-3.2h-3.2v-2c0-.9.3-1.5 1.6-1.5h1.7V3.2c-.3 0-1.3-.2-2.5-.2-2.5 0-4.2 1.5-4.2 4.3v2.3H7.3v3.2h2.8V21h3.4z"/></svg>
                </a>
            </div>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>© <?php echo esc_html(date('Y')); ?> Nasuno BPO OPC. All rights reserved.</span>
        <span>Mandaue City, Philippines</span>
    </div>
</footer>
<div class="map-modal" id="office-map-modal" hidden role="dialog" aria-modal="true" aria-labelledby="office-map-title">
    <div class="map-modal-panel">
        <div class="map-modal-heading"><div><span class="eyebrow">FIND OUR OFFICE</span><h2 id="office-map-title">ADG IT Center, Mandaue City</h2></div><button class="map-modal-close" type="button" aria-label="Close map">×</button></div>
        <p class="map-modal-address">7th Floor, ADG IT Center, Lopez Jaena St., Mandaue City, Philippines, 6014</p>
        <iframe class="map-modal-frame" title="Map showing ADG IT Center in Mandaue City" data-map-src="https://www.google.com/maps?q=7th%20floor%2C%20ADG%20IT%20Center%2C%20Lopez%20Jaena%20St%2C%20Mandaue%20City%2C%20Philippines%2C%206014&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</div>
<?php wp_footer(); ?>
</body>
</html>

