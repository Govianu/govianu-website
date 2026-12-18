<?php
if (!defined('ABSPATH')) exit;
$p = gv_project(get_query_var('gv_project'));
get_header();
$n = count($p['images']);
$wa = gv_wa_link('Hi Govianu, I am interested in ' . $p['name'] . ' (' . $p['area'] . '). Please share details.');
$price = gv_price_short($p);
$similar = array_values(array_filter(gv_projects(), function ($x) use ($p) {
    return $x['slug'] !== $p['slug'] && $x['available'] && ($x['city'] === $p['city'] || $x['cat'] === $p['cat']);
}));
usort($similar, function ($a, $b) { return (count($b['images']) > 0) <=> (count($a['images']) > 0); });
$tabs = ['overview' => 'Overview'];
if ($n) $tabs['gallery'] = 'Gallery';
if ($p['highlights']) $tabs['amenities'] = 'Amenities';
$tabs['location'] = 'Location';
$tabs['brochure'] = 'Brochure';
?>
<?php if ($n) : gv_hero(gv_project_slides($p)); else : ?>
<section class="gv-phero<?php echo $n ? '' : ' gv-phero--plain'; ?>">
    <?php if ($n) : ?><div class="gv-phero__bg" style="background-image:url('<?php echo esc_url(gv_img($p, 0)); ?>')"></div><?php endif; ?>
    <div class="gv-wrap gv-phero__in">
        <span class="gv-ribbon gv-ribbon--<?php echo esc_attr($p['status']); ?>"><?php echo esc_html(gv_status_label($p['status']) . ($p['handover'] ? ' · ' . $p['handover'] : '')); ?></span>
        <h1><?php echo esc_html($p['name']); ?></h1>
        <p class="gv-phero__tag"><?php echo esc_html($p['tagline']); ?></p>
        <p class="gv-phero__loc"><?php echo gv_icon('pin'); ?> <?php echo esc_html($p['address']); ?></p>
        <?php if ($price) : ?><p class="gv-phero__price"><?php echo esc_html($price); ?></p><?php endif; ?>
        <div class="gv-hero__btns">
            <a class="gv-btn gv-btn--gold gv-btn--lg js-enquire" href="#enquire" data-project="<?php echo esc_attr($p['name']); ?>">Book a site visit</a>
            <a class="gv-btn gv-btn--glass gv-btn--lg" href="<?php echo esc_url($wa); ?>" target="_blank" rel="noopener"><?php echo gv_icon('wa'); ?> WhatsApp</a>
            <a class="gv-btn gv-btn--glass gv-btn--lg" href="tel:<?php echo esc_attr(GV_PHONE); ?>"><?php echo gv_icon('phone'); ?> Call</a>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="gv-keybar">
    <div class="gv-wrap gv-keybar__grid">
        <div><span>Property type</span><strong><?php echo esc_html($p['type']); ?></strong></div>
        <?php if ($p['config']) : ?><div><span>Configuration</span><strong><?php echo esc_html($p['config']); ?></strong></div><?php endif; ?>
        <div><span>Location</span><strong><?php echo esc_html(gv_where($p)); ?></strong></div>
        <?php if ($p['price']) : ?><div><span>Price</span><strong><?php echo esc_html($p['price']); ?></strong></div><?php endif; ?>
        <?php if ($p['handover']) : ?><div><span>Status</span><strong><?php echo esc_html($p['handover']); ?></strong></div><?php endif; ?>
    </div>
</section>

<nav class="gv-ptabs" aria-label="Project sections">
    <div class="gv-wrap gv-ptabs__in">
        <?php foreach ($tabs as $k => $v) : ?><a href="#<?php echo esc_attr($k); ?>"><?php echo esc_html($v); ?></a><?php endforeach; ?>
        <a class="gv-ptabs__cta js-enquire" href="#enquire" data-project="<?php echo esc_attr($p['name']); ?>">Enquire now</a>
    </div>
</nav>

<div class="gv-wrap gv-pbody">
    <div class="gv-pmain">
        <section class="gv-block" id="overview">
            <p class="gv-eyebrow">Overview</p>
            <h2><?php echo esc_html($p['name']); ?></h2>
            <p class="gv-lead"><?php echo esc_html($p['tagline'] . '. ' . $p['type'] . ' in ' . gv_where($p) . '.'); ?></p>
            <?php if ($p['facts']) : ?>
            <div class="gv-facts">
                <?php foreach ($p['facts'] as $f) : ?><div class="gv-fact"><?php echo gv_icon('check'); ?><span><?php echo esc_html($f); ?></span></div><?php endforeach; ?>
            </div>
            <?php endif; ?>
        </section>

        <?php if ($n) : ?>
        <section class="gv-block" id="gallery">
            <p class="gv-eyebrow">Gallery</p>
            <h2>Take a look</h2>
            <div class="gv-gallery">
                <?php for ($i = 0; $i < $n; $i++) : ?>
                    <button type="button" class="gv-gallery__item<?php echo $i === 0 ? ' is-big' : ''; ?>" data-full="<?php echo esc_url(gv_img($p, $i)); ?>" data-i="<?php echo (int) $i; ?>"><img src="<?php echo esc_url(gv_img($p, $i, $i !== 0)); ?>" alt="<?php echo esc_attr($p['name'] . ' – image ' . ($i + 1)); ?>" loading="lazy"><span class="gv-gallery__zoom"><?php echo gv_icon('search'); ?></span></button>
                <?php endfor; ?>
            </div>
            <p class="gv-note"><?php echo !empty($p['ai']) ? 'Representative image only – actual project photos coming soon.' : 'Images are artist\'s impressions or actual photos, for illustration.'; ?></p>
        </section>
        <?php endif; ?>

        <?php if ($p['highlights']) : ?>
        <section class="gv-block" id="amenities">
            <p class="gv-eyebrow">Amenities</p>
            <h2>Highlights &amp; amenities</h2>
            <ul class="gv-amen">
                <?php foreach ($p['highlights'] as $h) : ?><li><?php echo gv_icon('check'); ?><span><?php echo esc_html($h); ?></span></li><?php endforeach; ?>
            </ul>
        </section>
        <?php endif; ?>

        <section class="gv-block" id="location">
            <p class="gv-eyebrow">Location</p>
            <h2>Where it is</h2>
            <?php if ($p['nearby']) : ?>
            <ul class="gv-near">
                <?php foreach ($p['nearby'] as $h) : ?><li><?php echo gv_icon('pin'); ?> <?php echo esc_html($h); ?></li><?php endforeach; ?>
            </ul>
            <?php endif; ?>
            <div class="gv-map"><iframe src="<?php echo esc_url(gv_map_embed($p)); ?>" loading="lazy" title="Map – <?php echo esc_attr($p['name']); ?>" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
            <?php if ($p['map']) : ?><p><a class="gv-btn gv-btn--outline" href="<?php echo esc_url($p['map']); ?>" target="_blank" rel="noopener"><?php echo gv_icon('pin'); ?> Open in Google Maps</a></p><?php endif; ?>
        </section>

        <?php echo gv_brochure_block($p); ?>

        <?php if ($p['price']) : ?><p class="gv-note">Prices as listed; availability and the final price are confirmed by our sales team.</p><?php endif; ?>
    </div>

    <aside class="gv-pside">
        <div class="gv-pside__sticky">
            <?php echo gv_enquiry_form($p['slug'], 'enquire', 'Interested in ' . $p['name'] . '?'); ?>
            <div class="gv-pside__quick">
                <a class="gv-btn gv-btn--dark" href="tel:<?php echo esc_attr(GV_PHONE); ?>"><?php echo gv_icon('phone'); ?> Call <?php echo esc_html(GV_PHONE_TXT); ?></a>
                <a class="gv-btn gv-btn--wa" href="<?php echo esc_url($wa); ?>" target="_blank" rel="noopener"><?php echo gv_icon('wa'); ?> WhatsApp</a>
            </div>
        </div>
    </aside>
</div>

<?php if ($n) : ?>
<div class="gv-lightbox" hidden>
    <button type="button" class="gv-lightbox__x" aria-label="Close"><?php echo gv_icon('close'); ?></button>
    <button type="button" class="gv-lightbox__nav gv-lightbox__prev" aria-label="Previous"><?php echo gv_icon('left'); ?></button>
    <img src="" alt="<?php echo esc_attr($p['name']); ?>">
    <button type="button" class="gv-lightbox__nav gv-lightbox__next" aria-label="Next"><?php echo gv_icon('right'); ?></button>
</div>
<?php endif; ?>

<?php if ($similar) : ?>
<section class="gv-sec gv-sec--alt">
    <div class="gv-wrap">
        <div class="gv-sec__head"><p class="gv-eyebrow">You may also like</p><h2>More projects</h2></div>
        <div class="gv-grid"><?php foreach (array_slice($similar, 0, 3) as $s) gv_card($s); ?></div>
    </div>
</section>
<?php endif; ?>
<?php get_footer();
