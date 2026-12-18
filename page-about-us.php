<?php
if (!defined('ABSPATH')) exit;
get_header();
$p = gv_project('grace-garden'); ?>
<section class="gv-pagehead">
    <div class="gv-wrap">
        <p class="gv-crumbs"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / About</p>
        <h1>About Govianu</h1>
        <p>Building boutique homes and commercial spaces in Bengaluru since 2010.</p>
    </div>
</section>
<section class="gv-why">
    <div class="gv-wrap gv-why__in">
        <div class="gv-why__text">
            <p class="gv-eyebrow">Who we are</p>
            <h2>Thoughtful buildings in the city's best addresses</h2>
            <p>Govianu Group has delivered over 1 million sq ft of residential and commercial space across Bengaluru and Mysuru. Our buildings are small by design – few homes per floor, open space on three sides and no common walls – so every family gets light, air and privacy.</p>
            <p>Alongside homes, we offer ready commercial floors, approved plots and land, and coffee estate investments in Chikmagalur.</p>
            <ul class="gv-ticks">
                <li><?php echo gv_icon('check'); ?> <?php echo count(gv_projects('completed')); ?> completed projects</li>
                <li><?php echo gv_icon('check'); ?> OC and CC approved buildings</li>
                <li><?php echo gv_icon('check'); ?> Transparent pricing, documents shared before booking</li>
            </ul>
            <p><a class="gv-btn gv-btn--gold" href="<?php echo esc_url(gv_url()); ?>">See our projects</a></p>
        </div>
        <div class="gv-why__img"><?php if ($p) : ?><img src="<?php echo esc_url(gv_img($p, 0)); ?>" alt="<?php echo esc_attr($p['name']); ?>" loading="lazy"><?php endif; ?></div>
    </div>
</section>
<?php while (have_posts()) : the_post(); if (trim(wp_strip_all_tags(get_the_content()))) : ?>
<section class="gv-sec gv-sec--tight"><div class="gv-wrap gv-content"><?php the_content(); ?></div></section>
<?php endif; endwhile; ?>
<section class="gv-sec gv-contact">
    <div class="gv-wrap gv-contact__in">
        <div class="gv-contact__info"><p class="gv-eyebrow">Talk to us</p><h2>Visit a Govianu project</h2><p>Our team will call you back and plan a site visit at your convenience.</p></div>
        <?php echo gv_enquiry_form(); ?>
    </div>
</section>
<?php get_footer();
