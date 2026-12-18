<?php
if (!defined('ABSPATH')) exit;
get_header();
$d = gv_data();
$cities = array_values(array_unique(array_map(function ($p) { return $p['city']; }, gv_projects())));
?>
<section class="gv-hero" aria-label="Featured projects">
    <?php foreach ($d['hero'] as $i => $h) :
        list($slug, $n) = array_pad(explode(':', $h), 2, '1');
        $p = gv_project($slug);
        if (!$p) continue;
        $img = gv_img($p, max(0, (int) $n - 1)); ?>
        <div class="gv-hero__slide<?php echo $i === 0 ? ' is-on' : ''; ?>" style="background-image:url('<?php echo esc_url($img); ?>')">
            <div class="gv-wrap gv-hero__text">
                <span class="gv-badge gv-badge--<?php echo esc_attr($p['status']); ?>"><?php echo esc_html(gv_status_label($p['status'])); ?></span>
                <h1><?php echo esc_html($p['name']); ?></h1>
                <p><?php echo esc_html($p['tagline']); ?></p>
                <div class="gv-hero__btns">
                    <a class="gv-btn gv-btn--gold" href="<?php echo esc_url(gv_url($p['slug'])); ?>">Explore project</a>
                    <a class="gv-btn gv-btn--ghost js-enquire" href="#enquire" data-project="<?php echo esc_attr($p['name']); ?>">Book a site visit</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <div class="gv-hero__dots"></div>
</section>

<section class="gv-search">
    <form class="gv-wrap gv-search__in js-search" action="<?php echo esc_url(gv_url()); ?>" data-base="<?php echo esc_attr(gv_url()); ?>" method="post">
        <label><span>Status</span>
            <select name="status">
                <option value="">All projects</option>
                <option value="ongoing">Ongoing</option>
                <option value="completed">Completed</option>
                <option value="upcoming">Upcoming</option>
            </select>
        </label>
        <label><span>Type</span>
            <select name="ptype">
                <option value="">Any type</option>
                <option value="residential">Residential</option>
                <option value="commercial">Commercial</option>
                <option value="land">Plots & land</option>
                <option value="estate">Estate & resort</option>
            </select>
        </label>
        <label><span>City</span>
            <select name="city">
                <option value="">Any city</option>
                <?php foreach ($cities as $c) : ?><option value="<?php echo esc_attr($c); ?>"><?php echo esc_html($c); ?></option><?php endforeach; ?>
            </select>
        </label>
        <button class="gv-btn gv-btn--gold" type="submit">Search projects</button>
    </form>
</section>

<section class="gv-stats">
    <div class="gv-wrap gv-stats__grid">
        <div><strong data-count="2010">2010</strong><span>Building since</span></div>
        <div><strong>1M+</strong><span>Sq ft delivered</span></div>
        <div><strong data-count="<?php echo count(gv_projects('completed')); ?>"><?php echo count(gv_projects('completed')); ?></strong><span>Completed projects</span></div>
        <div><strong data-count="<?php echo count(gv_projects('ongoing')) + count(gv_projects('upcoming')); ?>"><?php echo count(gv_projects('ongoing')) + count(gv_projects('upcoming')); ?></strong><span>Ongoing & upcoming</span></div>
    </div>
</section>

<section class="gv-sec">
    <div class="gv-wrap">
        <div class="gv-sec__head">
            <p class="gv-eyebrow">Our projects</p>
            <h2>Homes and spaces built to last</h2>
        </div>
        <div class="gv-tabs" role="tablist">
            <button class="is-on" data-tab="ongoing" type="button">Ongoing</button>
            <button data-tab="completed" type="button">Completed</button>
            <button data-tab="upcoming" type="button">Upcoming</button>
        </div>
        <?php foreach (['ongoing', 'completed', 'upcoming'] as $k => $s) :
            $list = gv_projects($s);
            usort($list, function ($a, $b) { return count($b['images']) <=> count($a['images']); }); ?>
            <div class="gv-grid gv-tabpane" data-pane="<?php echo esc_attr($s); ?>"<?php echo $k ? ' hidden' : ''; ?>>
                <?php foreach (array_slice($list, 0, 6) as $p) gv_card($p); ?>
            </div>
        <?php endforeach; ?>
        <p class="gv-center"><a class="gv-btn gv-btn--line" href="<?php echo esc_url(gv_url()); ?>">View all <?php echo count(gv_projects()); ?> projects</a></p>
    </div>
</section>

<section class="gv-why">
    <div class="gv-wrap gv-why__in">
        <div class="gv-why__text">
            <p class="gv-eyebrow">Why Govianu</p>
            <h2>Boutique buildings. Fewer neighbours. More light.</h2>
            <p>We build low-density homes in the best-connected parts of the city – most of our buildings have only a few homes per floor, open space on three sides and no common walls.</p>
            <ul class="gv-ticks">
                <li><?php echo gv_icon('check'); ?> OC and CC approved projects</li>
                <li><?php echo gv_icon('check'); ?> 100% Vaastu layouts</li>
                <li><?php echo gv_icon('check'); ?> 75% open space, no common walls on 3 sides</li>
                <li><?php echo gv_icon('check'); ?> Premium fittings – teak doors, Grohe / Jaguar sanitaryware</li>
                <li><?php echo gv_icon('check'); ?> 100% power backup, CCTV and 24/7 water</li>
                <li><?php echo gv_icon('check'); ?> Prime locations across Bengaluru and Mysuru</li>
            </ul>
        </div>
        <div class="gv-why__img">
            <?php $p = gv_project('jodidhar-atlantis'); if ($p) : ?><img src="<?php echo esc_url(gv_img($p, 0)); ?>" alt="<?php echo esc_attr($p['name']); ?>" loading="lazy"><?php endif; ?>
        </div>
    </div>
</section>

<?php if (!empty($d['coming'])) : ?>
<section class="gv-coming">
    <div class="gv-wrap">
        <p class="gv-eyebrow">Coming soon</p>
        <h2>New launches in</h2>
        <div class="gv-chips">
            <?php foreach ($d['coming'] as $c) : ?><span><?php echo gv_icon('pin'); ?> <?php echo esc_html($c); ?></span><?php endforeach; ?>
        </div>
        <p><a class="gv-btn gv-btn--gold js-enquire" href="#enquire" data-project="">Register your interest</a></p>
    </div>
</section>
<?php endif; ?>

<section class="gv-sec gv-contact" id="contact">
    <div class="gv-wrap gv-contact__in">
        <div class="gv-contact__info">
            <p class="gv-eyebrow">Talk to us</p>
            <h2>Plan a site visit</h2>
            <p>Tell us what you are looking for – our team will call you back with options, prices and a convenient visit time.</p>
            <ul class="gv-footer__contact">
                <li><a href="tel:<?php echo esc_attr(GV_PHONE); ?>"><?php echo gv_icon('phone'); ?> <?php echo esc_html(GV_PHONE_TXT); ?></a></li>
                <li><a href="<?php echo esc_url(gv_wa_link()); ?>" target="_blank" rel="noopener"><?php echo gv_icon('wa'); ?> Chat on WhatsApp</a></li>
                <li><a href="mailto:<?php echo esc_attr(GV_EMAIL); ?>"><?php echo gv_icon('mail'); ?> <?php echo esc_html(GV_EMAIL); ?></a></li>
                <li><a href="<?php echo esc_url(GV_MAP); ?>" target="_blank" rel="noopener"><?php echo gv_icon('pin'); ?> <?php echo esc_html(GV_ADDRESS); ?></a></li>
            </ul>
        </div>
        <?php echo gv_enquiry_form(); ?>
    </div>
</section>
<?php get_footer();
