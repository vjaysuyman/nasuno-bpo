<?php 
/* Template Name: Contact */ 
get_header(); 
$selected_service = sanitize_text_field(wp_unslash($_GET['service'] ?? ''));
?>

<main id="main">
    <section class="page-hero contact-hero has-background-video">
        <?php nasuno_background_video(); ?>
        <div class="container">
            <div class="eyebrow">CONTACT NASUNO</div>
            <h1>Let’s talk about<br><span>your next step.</span></h1>
            <p>Share a little about your goals and the support you’re looking for. Our team will be in touch.</p>
        </div>
    </section>
    <section class="contact-section">
      <div class="container contact-layout section-pad">
        <div class="contact-intro">
            <div class="eyebrow">START A CONVERSATION</div>
            <h2>We’d like to<br><span>hear from you.</span></h2>
            <p>Tell us what your business needs. We’ll discuss your goals and explore an outsourcing solution that fits.</p>
            <div class="contact-item">
                <span class="contact-icon" aria-hidden="true">✉</span><div><b>EMAIL</b>
                <a href="mailto:mlp@nasunobponbi.com">mlp@nasunobponbi.com</a></div>
            </div>
            <div class="contact-item">
                <span class="contact-icon" aria-hidden="true">⌖</span><div><b>OFFICE</b>
                <address>7th Floor, ADG IT Center<br>Lopez Jaena St., Mandaue City<br>Philippines, 6014</address>
                <a class="contact-map-link map-modal-trigger" href="#office-map-modal" data-map-modal>View address on map ↗</a></div>
            </div>
            <a class="contact-follow" href="https://www.facebook.com/profile.php?id=61587205171971&amp;sk=photos" target="_blank" rel="noopener noreferrer"><span class="facebook-mark">f</span><span><b>Follow Nasuno BPO</b><small>Connect with us on Facebook</small></span><span class="contact-arrow">↗</span></a>
        </div>
        
        <div class="form-card">
            <?php if(isset($_GET['sent']) && $_GET['sent'] === 'yes') : ?>
                <p class="form-notice" role="status">Thank you. Your message has been sent.</p>
            <?php elseif(isset($_GET['sent']) && $_GET['sent'] === 'invalid') : ?>
                <p class="form-notice form-notice-error" role="alert">Please check your name, email address, and message, then try again.</p>
            <?php elseif(isset($_GET['sent'])) : ?>
                <p class="form-notice form-notice-error" role="alert">We couldn’t send your message. Please email <a href="mailto:mlp@nasunobponbi.com">mlp@nasunobponbi.com</a>.</p>
            <?php endif; ?>
            
            <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                <input type="hidden" name="action" value="nasuno_contact">
                <?php wp_nonce_field('nasuno_contact', 'nasuno_nonce'); ?>
                <div class="form-honeypot" aria-hidden="true"><label>Leave this field empty<input name="website" tabindex="-1" autocomplete="off"></label></div>
                
                <div class="form-row">
                    <label>Your name
                        <input required name="name" maxlength="120" autocomplete="name" placeholder="Jane Smith">
                    </label>
                    <label>Work email
                        <input required type="email" name="email" autocomplete="email" placeholder="jane@company.com">
                    </label>
                </div>
                
                <label>Company name <span>(optional)</span>
                    <input name="company" maxlength="160" autocomplete="organization" placeholder="Your company">
                </label>
                
                <label>Service you’re interested in
                    <select name="service">
                        <option value="">Select a service</option>
                        <option <?php selected($selected_service, 'Customer Service'); ?>>Customer Service</option>
                        <option <?php selected($selected_service, 'Sales Representatives'); ?>>Sales Representatives</option>
                        <option <?php selected($selected_service, 'Data Entry'); ?>>Data Entry</option>
                        <option <?php selected($selected_service, 'Lead Generation'); ?>>Lead Generation</option>
                        <option <?php selected($selected_service, 'Not sure yet'); ?>>Not sure yet</option>
                    </select>
                </label>
                
                <label>How can we support you?
                    <textarea required name="message" maxlength="5000" rows="5" placeholder="Tell us about your goals and project..."></textarea>
                </label>
                
                <button class="button" type="submit">Send Inquiry ↗</button>
                <p class="form-privacy">Your information will only be used to respond to your inquiry.<?php if (get_privacy_policy_url()) : ?> <a href="<?php echo esc_url(get_privacy_policy_url()); ?>">Read our Privacy Policy</a>.<?php endif; ?></p>
            </form>
        </div>
      </div>
    </section>
</main>

<?php get_footer(); ?>

