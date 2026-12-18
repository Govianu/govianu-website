<?php
if (!defined('ABSPATH')) exit;
get_header();
$status = isset($_GET['status']) ? sanitize_key($_GET['status']) : '';
$cat = isset($_GET['ptype']) ? sanitize_key($_GET['ptype']) : '';
$city = isset($_GET['city']) ? sanitize_text_field(wp_unslash($_GET['city'])) : '';
// "commercial" and "land" in the menu are types, not statuses.
if (in_array($status, ['commercial', 'land'], true)) { $cat = $status; $status = ''; }
$all = gv_projects();
$cities = array_values(array_unique(array_map(function ($p) { return $p['city']; }, $all)));
$titles = ['ongoing' => 'Ongoing projects', 'completed' => 'Completed projects', 'upcoming' => 'Upcoming projects'];
$title = isset($titles[$status]) ? $titles[$status] : ($cat ? gv_cat_label($cat) : 'All projects');
$order = ['ongoing' => 0, 'upcoming' => 1, 'completed' => 2];
usort($all, function ($a, $b) use ($order) {
    $s = $order[$a['status']] <=> $order[$b['status']];
    return $s ?: count($b['images']) <=> count($a['images']);
});
?>
<section class="gv-pagehead">
    <div class="gv-wrap">
        <p class="gv-crumbs"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / Projects</p>
        <h1 class="js-ptitle"><?php echo esc_html($title); ?></h1>
        <p>Residential, commercial, land and estate projects by Govianu across Karnataka.</p>
    </div>
</section>

<section class="gv-sec gv-sec--tight">
    <div class="gv-wrap">
        <div class="gv-filter" data-status="<?php echo esc_attr($status); ?>" data-cat="<?php echo esc_attr($cat); ?>" data-city="<?php echo esc_attr($city); ?>">
            <div class="gv-filter__chips" data-group="status">
                <button type="button" data-v="">All</button>
                <button type="button" data-v="ongoing">Ongoing</button>
                <button type="button" data-v="completed">Completed</button>
                <button type="button" data-v="upcoming">Upcoming</button>
            </div>
            <div class="gv-filter__selects">
                <select data-group="ptype" aria-label="Type">
                    <option value="">Any type</option>
                    <?php foreach (['residential', 'commercial', 'land', 'estate'] as $c) : ?>
                        <option value="<?php echo esc_attr($c); ?>"><?php echo esc_html(gv_cat_label($c)); ?></option>
                    <?php endforeach; ?>
                </select>
                <select data-group="city" aria-label="City">
                    <option value="">Any city</option>
                    <?php foreach ($cities as $c) : ?><option value="<?php echo esc_attr($c); ?>"><?php echo esc_html($c); ?></option><?php endforeach; ?>
                </select>
            </div>
        </div>
        <p class="gv-count"><span class="js-count"><?php echo count($all); ?></span> projects</p>
        <div class="gv-grid gv-grid--all">
            <?php foreach ($all as $p) gv_card($p); ?>
        </div>
        <p class="gv-empty" hidden>No projects match. <a href="<?php echo esc_url(gv_url()); ?>">Show all projects</a></p>
    </div>
</section>

<section class="gv-sec gv-contact">
    <div class="gv-wrap gv-contact__in">
        <div class="gv-contact__info">
            <p class="gv-eyebrow">Need help choosing?</p>
            <h2>Tell us what you need</h2>
            <p>Share your preferred area, home size and budget – we will suggest the projects that fit and arrange a site visit.</p>
            <p><a class="gv-btn gv-btn--line" href="tel:<?php echo esc_attr(GV_PHONE); ?>"><?php echo gv_icon('phone'); ?> Call <?php echo esc_html(GV_PHONE_TXT); ?></a></p>
        </div>
        <?php echo gv_enquiry_form(); ?>
    </div>
</section>
<?php get_footer();
