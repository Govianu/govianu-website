<?php
if (!defined('ABSPATH')) exit;
get_header();
$up = home_url('/wp-content/uploads/2026/01/');
$hero = $up . 'govianu-ace-grand-004-scaled.jpg';
$pdf = $up . 'govianu-investment-partnership-details.pdf';
?>
<section class="gv-ihero" style="background-image:url('<?php echo esc_url($hero); ?>')">
    <div class="gv-wrap gv-ihero__in">
        <p class="gv-eyebrow">Investment partnership</p>
        <h1>Investing in tomorrow's homes, today</h1>
        <p>Govianu Wealth Management Private Limited offers partnership opportunities in carefully selected real estate, hospitality and estate projects – built for asset-backed growth, transparency and long-term value.</p>
        <div class="gv-hero__btns">
            <a class="gv-btn gv-btn--gold gv-btn--lg js-enquire" href="#enquire" data-project="Investment partnership">Talk to our team</a>
            <a class="gv-btn gv-btn--glass gv-btn--lg" href="#opportunities">See opportunities</a>
        </div>
    </div>
</section>

<section class="gv-stats gv-stats--tight">
    <div class="gv-wrap gv-stats__grid">
        <div><strong>2010</strong><span>Building since</span></div>
        <div><strong>1M+</strong><span>Sq ft delivered</span></div>
        <div><strong><?php echo count(gv_projects('completed')); ?></strong><span>Completed projects</span></div>
        <div><strong><?php echo count(gv_projects('ongoing')) + count(gv_projects('upcoming')); ?></strong><span>Ongoing &amp; upcoming</span></div>
        <div><strong>4</strong><span>Cities</span></div>
    </div>
</section>

<section class="gv-ipillars">
    <div class="gv-wrap">
        <div class="gv-sec__head gv-reveal"><p class="gv-eyebrow">Partnership overview</p><h2>Why partner with Govianu</h2></div>
        <div class="gv-ipillars__grid">
            <?php foreach ([
                ['check', 'Why invest with Govianu', ['Asset-backed real estate and hospitality projects', 'Structured partnership and joint venture models', 'Transparent agreements and clear exit strategies', 'Experienced project planning and execution', 'Quality construction and timely delivery']],
                ['home', 'What we bring', ['Project feasibility and concept development', 'Architectural planning and approvals', 'Construction and project management', 'Marketing, sales and handover support']],
                ['form', 'Transparency & compliance', ['Clearly defined partnership structures', 'Milestone-based development approach', 'Documented agreements and disclosures', 'Ethical and professional execution']],
            ] as $c) : ?>
                <div class="gv-ipillar gv-reveal">
                    <span class="gv-why__ic"><?php echo gv_icon($c[0]); ?></span>
                    <h3><?php echo esc_html($c[1]); ?></h3>
                    <ul><?php foreach ($c[2] as $li) : ?><li><?php echo esc_html($li); ?></li><?php endforeach; ?></ul>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="gv-igallery">
    <div class="gv-wrap gv-igallery__grid">
        <?php foreach (['investment-opportunity_govianu-scaled.jpg', 'best-investment-plans_govianu-scaled.jpg', 'investment-overview_govianu-scaled.jpg'] as $f) : ?>
            <img class="gv-reveal" src="<?php echo esc_url($up . $f); ?>" alt="Govianu investment partnership" loading="lazy">
        <?php endforeach; ?>
    </div>
</section>

<div id="opportunities"></div>
<?php gv_showcase(gv_showcase_items(['svaasa', 'jaganathapura-land', 'antharasanahalli-plots', 'belagumba-plots', 'gm-govianu', 'design-pro'])); ?>

<section class="gv-ibook">
    <div class="gv-wrap">
        <div class="gv-sec__head gv-reveal"><p class="gv-eyebrow">Partnership details</p><h2>Read the investment brochure</h2></div>
        <?php if (shortcode_exists('3d-flip-book')) : ?>
            <div class="gv-ibook__book"><?php echo do_shortcode('[3d-flip-book mode="fullscreen" id="3605"][/3d-flip-book]'); ?></div>
        <?php endif; ?>
        <p class="gv-center"><a class="gv-btn gv-btn--outline" href="<?php echo esc_url($pdf); ?>" target="_blank" rel="noopener">Open the brochure (PDF)</a></p>
        <p class="gv-inote"><b>Note:</b> Govianu does not provide financial or banking services, loans or financial advice. All opportunities are linked to real assets and project-based development.</p>
    </div>
</section>

<section class="gv-sec gv-contact">
    <div class="gv-wrap gv-contact__in">
        <div class="gv-contact__info">
            <p class="gv-eyebrow">Talk to us</p>
            <h2>Discuss a partnership</h2>
            <p>Share your interest and our team will call you with the current opportunities, documents and site visits.</p>
            <ul class="gv-contactlist">
                <li><a href="tel:<?php echo esc_attr(GV_PHONE); ?>"><?php echo gv_icon('phone'); ?> <?php echo esc_html(GV_PHONE_TXT); ?></a></li>
                <li><a href="mailto:<?php echo esc_attr(GV_EMAIL); ?>"><?php echo gv_icon('mail'); ?> <?php echo esc_html(GV_EMAIL); ?></a></li>
            </ul>
        </div>
        <?php echo gv_enquiry_form('', 'enquire', 'Investment enquiry'); ?>
    </div>
</section>
<?php get_footer();
