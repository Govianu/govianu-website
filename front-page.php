<?php
if (!defined('ABSPATH')) exit;
get_header();
$d = gv_data();
$slides = [];
foreach ($d['hero'] as $h) {
    list($slug, $n) = array_pad(explode(':', $h), 2, '1');
    $p = gv_project($slug);
    if ($p && gv_img($p, max(0, (int) $n - 1))) $slides[] = [$p, gv_img($p, max(0, (int) $n - 1))];
}
?>
<section class="gv-hero" aria-label="Featured projects">
    <div class="gv-hero__track">
    <?php foreach ($slides as $i => $s) : list($p, $img) = $s; ?>
        <div class="gv-hero__slide<?php echo $i === 0 ? ' is-on' : ''; ?>">
            <div class="gv-hero__bg" style="background-image:url('<?php echo esc_url($img); ?>')"></div>
            <a class="gv-hero__link" href="<?php echo esc_url(gv_url($p['slug'])); ?>" aria-label="<?php echo esc_attr($p['name']); ?>"></a>
            <div class="gv-wrap gv-hero__text">
                <span class="gv-hero__kicker"><?php echo esc_html(gv_status_label($p['status']) . ' · ' . $p['area'] . ', ' . $p['city']); ?></span>
                <h1><?php echo esc_html($p['name']); ?></h1>
                <p><?php echo esc_html($p['tagline']); ?></p>
                <?php $pr = gv_price_short($p); if ($pr) : ?><p class="gv-hero__price"><?php echo esc_html($pr); ?></p><?php endif; ?>
                <div class="gv-hero__btns">
                    <a class="gv-btn gv-btn--gold gv-btn--lg" href="<?php echo esc_url(gv_url($p['slug'])); ?>">Explore project <?php echo gv_icon('arrow'); ?></a>
                    <a class="gv-btn gv-btn--glass gv-btn--lg js-enquire" href="#enquire" data-project="<?php echo esc_attr($p['name']); ?>">Book a site visit</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
    <?php if (count($slides) > 1) : ?>
    <button type="button" class="gv-hero__arrow js-hero-prev" aria-label="Previous"><?php echo gv_icon('left'); ?></button>
    <button type="button" class="gv-hero__arrow js-hero-next" aria-label="Next"><?php echo gv_icon('right'); ?></button>
    <div class="gv-hero__nav"></div>
    <?php endif; ?>
</section>

<?php gv_finder(); ?>

<section class="gv-stats">
    <div class="gv-wrap gv-stats__grid">
        <div class="gv-reveal"><strong data-count="2010" data-plain="1">2010</strong><span>Building since</span></div>
        <div class="gv-reveal"><strong><b data-count="1">1</b>M+</strong><span>Sq ft delivered</span></div>
        <div class="gv-reveal"><strong data-count="<?php echo count(gv_projects('completed')); ?>"><?php echo count(gv_projects('completed')); ?></strong><span>Completed projects</span></div>
        <div class="gv-reveal"><strong data-count="<?php echo count(gv_projects('ongoing')) + count(gv_projects('upcoming')); ?>"><?php echo count(gv_projects('ongoing')) + count(gv_projects('upcoming')); ?></strong><span>Ongoing &amp; upcoming</span></div>
        <div class="gv-reveal"><strong data-count="4">4</strong><span>Cities</span></div>
    </div>
</section>

<?php $sp = gv_project('earthis'); if ($sp && gv_img($sp, 0)) : ?>
<section class="gv-spot">
    <div class="gv-wrap gv-spot__in">
        <div class="gv-spot__img gv-reveal"><img src="<?php echo esc_url(gv_img($sp, 0)); ?>" alt="<?php echo esc_attr($sp['name']); ?>" loading="lazy"><span class="gv-ribbon gv-ribbon--ongoing">Ready to move</span></div>
        <div class="gv-spot__text gv-reveal">
            <p class="gv-eyebrow">Project spotlight</p>
            <h2><?php echo esc_html($sp['name']); ?></h2>
            <p class="gv-spot__loc"><?php echo gv_icon('pin'); ?> <?php echo esc_html($sp['address']); ?></p>
            <div class="gv-spot__facts">
                <div><b>66</b><span>Homes</span></div>
                <div><b>1,900</b><span>Sq ft 3 BHK</span></div>
                <div><b>P + 11</b><span>Floors</span></div>
                <div><b>40 ft</b><span>Open space all round</span></div>
            </div>
            <p><?php echo esc_html(gv_price_short($sp)); ?> base price · OC and CC · Gym, jogging track, kids' play area and garden.</p>
            <div class="gv-hero__btns">
                <a class="gv-btn gv-btn--gold" href="<?php echo esc_url(gv_url($sp['slug'])); ?>">View project</a>
                <a class="gv-btn gv-btn--outline js-enquire" href="#enquire" data-project="<?php echo esc_attr($sp['name']); ?>">Enquire now</a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="gv-ventures" id="ventures">
    <div class="gv-wrap">
        <div class="gv-sec__head gv-reveal"><p class="gv-eyebrow">Our ventures</p><h2>More ways to grow with Govianu</h2></div>
        <div class="gv-ventures__grid">
            <?php foreach (gv_ventures() as $i => $v) : ?>
                <a class="gv-venture gv-venture--<?php echo (int) $i; ?> gv-reveal" href="<?php echo esc_url($v['url']); ?>" target="_blank" rel="noopener">
                    <span class="gv-venture__tag"><?php echo esc_html($v['tag']); ?></span>
                    <h3><?php echo esc_html($v['name']); ?></h3>
                    <p><?php echo esc_html($v['text']); ?></p>
                    <span class="gv-venture__go">Visit website <?php echo gv_icon('arrow'); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php $sv = gv_project('svaasa'); if ($sv && gv_img($sv, 0)) : ?>
<section class="gv-invest" style="background-image:url('<?php echo esc_url(gv_img($sv, 0)); ?>')">
    <div class="gv-wrap gv-invest__in gv-reveal">
        <p class="gv-eyebrow">For investors</p>
        <h2>Own a coffee estate in Chikmagalur</h2>
        <p>Harvest-ready coffee plantation with resort access in the Western Ghats – ₹50 Lakhs per acre.</p>
        <div class="gv-hero__btns">
            <a class="gv-btn gv-btn--gold gv-btn--lg" href="<?php echo esc_url(gv_url('svaasa')); ?>">Explore Svaasa</a>
            <a class="gv-btn gv-btn--glass gv-btn--lg" href="<?php echo esc_url(home_url('/investment-partnership-opportunities/')); ?>">Investment partnership</a>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="gv-why">
    <div class="gv-wrap">
        <div class="gv-sec__head gv-reveal"><p class="gv-eyebrow">Why Govianu</p><h2>Boutique buildings. Fewer neighbours. More light.</h2></div>
        <div class="gv-why__grid">
            <?php foreach ([
                ['check', 'OC & CC approved', 'Clear approvals and documents shared before you book.'],
                ['home', 'Few homes per floor', 'Low-density buildings – most with 2 to 4 homes per floor.'],
                ['arrow', '75% open space', 'No common walls on three sides for light, air and privacy.'],
                ['pin', 'Prime locations', 'Sahakar Nagar, Sanjaynagar, Dollars Colony, Seshadripuram and more.'],
                ['phone', '100% power backup', 'Lifts, CCTV, 24/7 security and Cauvery + borewell water.'],
                ['form', 'Premium finishes', 'Teak main doors, Grohe / Jaguar fittings and 100% Vaastu layouts.'],
            ] as $w) : ?>
                <div class="gv-why__item gv-reveal"><span class="gv-why__ic"><?php echo gv_icon($w[0]); ?></span><h3><?php echo esc_html($w[1]); ?></h3><p><?php echo esc_html($w[2]); ?></p></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="gv-sec gv-contact" id="contact">
    <div class="gv-wrap gv-contact__in">
        <div class="gv-contact__info gv-reveal">
            <p class="gv-eyebrow">Talk to us</p>
            <h2>Plan a site visit</h2>
            <p>Tell us what you are looking for – our team will call you back with options, prices and a convenient visit time.</p>
            <ul class="gv-contactlist">
                <li><a href="tel:<?php echo esc_attr(GV_PHONE); ?>"><?php echo gv_icon('phone'); ?> <?php echo esc_html(GV_PHONE_TXT); ?></a></li>
                <li><a href="<?php echo esc_url(gv_wa_link()); ?>" target="_blank" rel="noopener"><?php echo gv_icon('wa'); ?> WhatsApp <?php echo esc_html(GV_WA_TXT); ?></a></li>
                <li><a href="mailto:<?php echo esc_attr(GV_EMAIL); ?>"><?php echo gv_icon('mail'); ?> <?php echo esc_html(GV_EMAIL); ?></a></li>
                <li><a href="<?php echo esc_url(GV_MAP); ?>" target="_blank" rel="noopener"><?php echo gv_icon('pin'); ?> <?php echo esc_html(GV_ADDRESS); ?></a></li>
            </ul>
        </div>
        <?php echo gv_enquiry_form(); ?>
    </div>
</section>
<?php get_footer();
