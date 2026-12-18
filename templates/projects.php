<?php
if (!defined('ABSPATH')) exit;
get_header();
$f = sanitize_key(get_query_var('gv_status'));
$names = ['ongoing' => 'Ongoing projects', 'completed' => 'Completed projects', 'upcoming' => 'Upcoming projects', 'residential' => 'Residential projects',
    'commercial' => 'Commercial spaces', 'land' => 'Plots & land', 'estate' => 'Estate & resort'];
foreach (gv_cities() as $c => $s) $names[$s] = 'Projects in ' . $c;
$title = isset($names[$f]) ? $names[$f] : 'All projects';
?>
<?php $hs = gv_hero_filter_slides($f);
$cnt = $f ? count(array_filter(gv_data()['projects'], function ($p) use ($f) { $c = array_search($f, gv_cities(), true); return $c ? $p['city'] === $c : ($p['cat'] === $f || $p['status'] === $f); })) : count(gv_data()['projects']);
gv_hero($hs, ['title' => $title, 'count' => $cnt]); ?>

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
