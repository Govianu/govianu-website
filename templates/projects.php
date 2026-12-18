<?php
if (!defined('ABSPATH')) exit;
get_header();
$f = sanitize_key(get_query_var('gv_status'));
$names = ['ongoing' => 'Ongoing projects', 'completed' => 'Completed projects', 'upcoming' => 'Upcoming projects', 'residential' => 'Residential projects',
    'commercial' => 'Commercial spaces', 'land' => 'Plots & land', 'estate' => 'Estate & resort'];
foreach (gv_cities() as $c => $s) $names[$s] = 'Projects in ' . $c;
$title = isset($names[$f]) ? $names[$f] : 'All projects';
?>
<section class="gv-pagehead">
    <div class="gv-wrap">
        <p class="gv-crumbs"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / <a href="<?php echo esc_url(gv_url()); ?>">Projects</a></p>
        <h1><?php echo esc_html($title); ?></h1>
        <p>Homes, commercial spaces, plots and estates by Govianu across Bengaluru, Mysuru, Chikmagalur and Tumakuru.</p>
    </div>
</section>

<?php gv_finder($f, ''); ?>

<section class="gv-sec gv-contact">
    <div class="gv-wrap gv-contact__in">
        <div class="gv-contact__info">
            <p class="gv-eyebrow">Need help choosing?</p>
            <h2>Tell us what you need</h2>
            <p>Share your preferred area, home size and budget – we will suggest the projects that fit and arrange a site visit.</p>
            <p><a class="gv-btn gv-btn--outline" href="tel:<?php echo esc_attr(GV_PHONE); ?>"><?php echo gv_icon('phone'); ?> Call <?php echo esc_html(GV_PHONE_TXT); ?></a></p>
        </div>
        <?php echo gv_enquiry_form(); ?>
    </div>
</section>
<?php get_footer();
