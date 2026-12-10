<?php get_header(); ?>

<main id="main" class="container content-page">
    <div class="eyebrow">NASUNO BPO OPC</div>
    <h1><?php the_title(); ?></h1>
    
    <?php while(have_posts()) : the_post(); ?>
        <div class="prose">
            <?php the_content(); ?>
        </div>
    <?php endwhile; ?>
    
    <a class="button" href="<?php echo esc_url(nasuno_page_url('contact-us')); ?>">Talk to Our Team ↗</a>
</main>

<?php get_footer(); ?>
