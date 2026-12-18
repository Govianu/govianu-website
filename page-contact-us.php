<?php
if (!defined('ABSPATH')) exit;
get_header(); ?>
<section class="gv-pagehead">
    <div class="gv-wrap">
        <p class="gv-crumbs"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / Contact</p>
        <h1>Contact us</h1>
        <p>Call, WhatsApp or send us your enquiry – we usually call back within a few hours.</p>
    </div>
</section>
<section class="gv-sec gv-contact">
    <div class="gv-wrap gv-contact__in">
        <div class="gv-contact__info">
            <h2>Govianu office</h2>
            <ul class="gv-footer__contact">
                <li><a href="tel:<?php echo esc_attr(GV_PHONE); ?>"><?php echo gv_icon('phone'); ?> <?php echo esc_html(GV_PHONE_TXT); ?></a></li>
                <li><a href="<?php echo esc_url(gv_wa_link()); ?>" target="_blank" rel="noopener"><?php echo gv_icon('wa'); ?> Chat on WhatsApp</a></li>
                <li><a href="mailto:<?php echo esc_attr(GV_EMAIL); ?>"><?php echo gv_icon('mail'); ?> <?php echo esc_html(GV_EMAIL); ?></a></li>
                <li><a href="<?php echo esc_url(GV_MAP); ?>" target="_blank" rel="noopener"><?php echo gv_icon('pin'); ?> <?php echo esc_html(GV_ADDRESS); ?></a></li>
            </ul>
            <div class="gv-map"><iframe src="<?php echo esc_url('https://maps.google.com/maps?q=' . rawurlencode('Govianu, ' . GV_ADDRESS) . '&z=15&output=embed'); ?>" loading="lazy" title="Govianu office map"></iframe></div>
        </div>
        <?php echo gv_enquiry_form(); ?>
    </div>
</section>
<?php get_footer();
