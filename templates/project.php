<?php
if (!defined('ABSPATH')) exit;
$p = gv_project(get_query_var('gv_project'));
get_header();
$n = count($p['images']);
$wa = gv_wa_link('Hi Govianu, I am interested in ' . $p['name'] . ' (' . $p['area'] . '). Please share details.');
$similar = array_values(array_filter(gv_projects(), function ($x) use ($p) {
    return $x['slug'] !== $p['slug'] && $x['status'] !== 'completed' && ($x['cat'] === $p['cat'] || $x['city'] === $p['city']);
}));
usort($similar, function ($a, $b) { return count($b['images']) <=> count($a['images']); });
?>
<section class="gv-phero<?php echo $n ? '' : ' gv-phero--plain'; ?>"<?php if ($n) : ?> style="background-image:url('<?php echo esc_url(gv_img($p, 0)); ?>')"<?php endif; ?>>
    <div class="gv-wrap gv-phero__in">
        <p class="gv-crumbs"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / <a href="<?php echo esc_url(gv_url()); ?>">Projects</a> / <?php echo esc_html($p['name']); ?></p>
        <span class="gv-badge gv-badge--<?php echo esc_attr($p['status']); ?>"><?php echo esc_html(gv_status_label($p['status'])); ?></span>
        <h1><?php echo esc_html($p['name']); ?></h1>
        <p class="gv-phero__loc"><?php echo gv_icon('pin'); ?> <?php echo esc_html($p['address']); ?></p>
        <div class="gv-hero__btns">
            <a class="gv-btn gv-btn--gold js-enquire" href="#enquire" data-project="<?php echo esc_attr($p['name']); ?>">Book a site visit</a>
            <a class="gv-btn gv-btn--ghost" href="<?php echo esc_url($wa); ?>" target="_blank" rel="noopener"><?php echo gv_icon('wa'); ?> WhatsApp</a>
        </div>
    </div>
</section>

<section class="gv-keybar">
    <div class="gv-wrap gv-keybar__grid">
        <div><span>Type</span><strong><?php echo esc_html($p['type']); ?></strong></div>
        <?php if ($p['config']) : ?><div><span>Configuration</span><strong><?php echo esc_html($p['config']); ?></strong></div><?php endif; ?>
        <div><span>Location</span><strong><?php echo esc_html($p['area'] . ', ' . $p['city']); ?></strong></div>
        <?php if ($p['price']) : ?><div><span>Price</span><strong><?php echo esc_html($p['price']); ?></strong></div><?php endif; ?>
    </div>
</section>

<div class="gv-wrap gv-pbody">
    <div class="gv-pmain">
        <?php if ($n) : ?>
        <section class="gv-gallery" aria-label="Gallery">
            <div class="gv-gallery__main"><img src="<?php echo esc_url(gv_img($p, 0)); ?>" alt="<?php echo esc_attr($p['name']); ?>" class="js-gmain"></div>
            <?php if ($n > 1) : ?>
            <div class="gv-gallery__thumbs">
                <?php for ($i = 0; $i < $n; $i++) : ?>
                    <button type="button" class="<?php echo $i ? '' : 'is-on'; ?>" data-full="<?php echo esc_url(gv_img($p, $i)); ?>"><img src="<?php echo esc_url(gv_img($p, $i, true)); ?>" alt="<?php echo esc_attr($p['name'] . ' image ' . ($i + 1)); ?>" loading="lazy"></button>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
            <p class="gv-note">Images are artist's impressions or actual photos for illustration.</p>
        </section>
        <?php endif; ?>

        <section class="gv-block">
            <h2>Overview</h2>
            <p><?php echo esc_html($p['name'] . ' – ' . $p['tagline'] . '. ' . $p['type'] . ' in ' . $p['area'] . ', ' . $p['city'] . '.'); ?></p>
            <?php if ($p['facts']) : ?>
            <ul class="gv-facts">
                <?php foreach ($p['facts'] as $f) : ?><li><?php echo gv_icon('check'); ?> <?php echo esc_html($f); ?></li><?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </section>

        <?php if ($p['highlights']) : ?>
        <section class="gv-block">
            <h2>Highlights & amenities</h2>
            <ul class="gv-amen">
                <?php foreach ($p['highlights'] as $h) : ?><li><?php echo esc_html($h); ?></li><?php endforeach; ?>
            </ul>
        </section>
        <?php endif; ?>

        <?php if ($p['nearby']) : ?>
        <section class="gv-block">
            <h2>Location advantages</h2>
            <ul class="gv-near">
                <?php foreach ($p['nearby'] as $h) : ?><li><?php echo gv_icon('pin'); ?> <?php echo esc_html($h); ?></li><?php endforeach; ?>
            </ul>
        </section>
        <?php endif; ?>

        <section class="gv-block">
            <h2>Location</h2>
            <div class="gv-map"><iframe src="<?php echo esc_url(gv_map_embed($p)); ?>" loading="lazy" title="Map – <?php echo esc_attr($p['name']); ?>" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
            <?php if ($p['map']) : ?><p><a class="gv-btn gv-btn--line" href="<?php echo esc_url($p['map']); ?>" target="_blank" rel="noopener"><?php echo gv_icon('pin'); ?> Open in Google Maps</a></p><?php endif; ?>
        </section>

        <?php if ($p['price']) : ?><p class="gv-note">Prices as listed; availability and final price are confirmed by our sales team.</p><?php endif; ?>
    </div>

    <aside class="gv-pside">
        <div class="gv-pside__sticky">
            <?php echo gv_enquiry_form($p['slug'], 'enquire', 'Enquire about ' . $p['name']); ?>
            <div class="gv-pside__quick">
                <a class="gv-btn gv-btn--line" href="tel:<?php echo esc_attr(GV_PHONE); ?>"><?php echo gv_icon('phone'); ?> Call us</a>
                <a class="gv-btn gv-btn--wa" href="<?php echo esc_url($wa); ?>" target="_blank" rel="noopener"><?php echo gv_icon('wa'); ?> WhatsApp</a>
            </div>
        </div>
    </aside>
</div>

<?php if ($similar) : ?>
<section class="gv-sec gv-sec--alt">
    <div class="gv-wrap">
        <div class="gv-sec__head"><p class="gv-eyebrow">You may also like</p><h2>Similar projects</h2></div>
        <div class="gv-grid"><?php foreach (array_slice($similar, 0, 3) as $s) gv_card($s); ?></div>
    </div>
</section>
<?php endif; ?>
<?php get_footer();
