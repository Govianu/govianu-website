<?php if (!defined('ABSPATH')) exit; ?>
</main>
<section class="gv-cta">
    <div class="gv-wrap gv-cta__in">
        <div>
            <h2>Ready to see your new home?</h2>
            <p>Book a free site visit – our team will pick a time that suits you.</p>
        </div>
        <div class="gv-cta__btns">
            <a class="gv-btn gv-btn--black js-enquire" href="#enquire">Book a site visit</a>
            <a class="gv-btn gv-btn--white" href="tel:<?php echo esc_attr(GV_PHONE); ?>"><?php echo gv_icon('phone'); ?> <?php echo esc_html(GV_PHONE_TXT); ?></a>
        </div>
    </div>
</section>
<footer class="gv-footer">
    <div class="gv-wrap gv-footer__grid">
        <div>
            <img class="gv-footer__logo" src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/logo.png'); ?>" alt="Govianu" width="190" height="40" loading="lazy">
            <p>Boutique homes, commercial spaces, plots and estate investments across Bengaluru, Mysuru, Chikmagalur and Tumakuru – built with care since 2010.</p>
            <div class="gv-social">
                <a href="<?php echo esc_url(GV_INSTAGRAM); ?>" target="_blank" rel="noopener" aria-label="Instagram"><?php echo gv_icon('ig'); ?></a>
                <a href="<?php echo esc_url(GV_FACEBOOK); ?>" target="_blank" rel="noopener" aria-label="Facebook"><?php echo gv_icon('fb'); ?></a>
                <a href="<?php echo esc_url(gv_wa_link('Hi Govianu, I would like to know about your projects.')); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo gv_icon('wa'); ?></a>
            </div>
        </div>
        <div>
            <h4>Projects</h4>
            <ul>
                <li><a href="<?php echo esc_url(gv_url('ongoing')); ?>">Ongoing projects</a></li>
                <li><a href="<?php echo esc_url(gv_url('upcoming')); ?>">Upcoming projects</a></li>
                <li><a href="<?php echo esc_url(gv_url('completed')); ?>">Completed projects</a></li>
                <li><a href="<?php echo esc_url(gv_url('commercial')); ?>">Commercial spaces</a></li>
                <li><a href="<?php echo esc_url(gv_url('land')); ?>">Plots &amp; land</a></li>
            </ul>
        </div>
        <div>
            <h4>Cities</h4>
            <ul>
                <?php foreach (gv_cities() as $c => $s) : ?><li><a href="<?php echo esc_url(gv_url($s)); ?>">Projects in <?php echo esc_html($c); ?></a></li><?php endforeach; ?>
            </ul>
            <h4 class="gv-footer__h2">Our ventures</h4>
            <ul>
                <?php foreach (gv_ventures() as $v) : ?><li><a href="<?php echo esc_url($v['url']); ?>" target="_blank" rel="noopener"><?php echo esc_html($v['name']); ?></a></li><?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h4>Company</h4>
            <ul>
                <li><a href="<?php echo esc_url(home_url('/about-us/')); ?>">About us</a></li>
                <li><a href="<?php echo esc_url(home_url('/investment-partnership-opportunities/')); ?>">Investors</a></li>
                <li><a href="<?php echo esc_url(home_url('/jv-property/')); ?>">Joint venture</a></li>
                <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact us</a></li>
                <li><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy policy</a></li>
            </ul>
        </div>
        <div>
            <h4>Get in touch</h4>
            <ul class="gv-contactlist">
                <li><a href="tel:<?php echo esc_attr(GV_PHONE); ?>"><?php echo gv_icon('phone'); ?> <?php echo esc_html(GV_PHONE_TXT); ?></a></li>
                <li><a href="<?php echo esc_url(gv_wa_link()); ?>" target="_blank" rel="noopener"><?php echo gv_icon('wa'); ?> <?php echo esc_html(GV_WA_TXT); ?></a></li>
                <li><a href="mailto:<?php echo esc_attr(GV_EMAIL); ?>"><?php echo gv_icon('mail'); ?> <?php echo esc_html(GV_EMAIL); ?></a></li>
                <li><a href="<?php echo esc_url(GV_MAP); ?>" target="_blank" rel="noopener"><?php echo gv_icon('pin'); ?> <?php echo esc_html(GV_ADDRESS); ?></a></li>
            </ul>
        </div>
    </div>
    <div class="gv-footer__bottom">
        <div class="gv-wrap">© <?php echo esc_html(date('Y')); ?> Govianu. All rights reserved. · Images are for illustration. Prices and availability are subject to change; our sales team confirms the details.</div>
    </div>
</footer>

<div class="gv-float" aria-label="Quick contact">
    <a class="js-enquire" href="#enquire" aria-label="Enquire"><?php echo gv_icon('form'); ?><span>Enquire</span></a>
    <a href="tel:<?php echo esc_attr(GV_PHONE); ?>" aria-label="Call"><?php echo gv_icon('phone'); ?><span>Call</span></a>
    <a href="<?php echo esc_url(gv_wa_link('Hi Govianu, I would like to know about your projects.')); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo gv_icon('wa'); ?><span>WhatsApp</span></a>
</div>

<div class="gv-chat" hidden>
    <button type="button" class="gv-chat__x" aria-label="Close"><?php echo gv_icon('close'); ?></button>
    <a href="<?php echo esc_url(gv_wa_link('Hi Govianu, I would like to know about your projects.')); ?>" target="_blank" rel="noopener">
        <strong>We're online!</strong>
        <span>How can we help you find your home? Chat with us on WhatsApp.</span>
    </a>
</div>
<a class="gv-chatbtn" href="<?php echo esc_url(gv_wa_link('Hi Govianu, I would like to know about your projects.')); ?>" target="_blank" rel="noopener" aria-label="Chat with us"><?php echo gv_icon('chat'); ?><span>CHAT</span></a>

<div class="gv-modal" id="gv-modal" hidden>
    <div class="gv-modal__box" role="dialog" aria-modal="true" aria-label="Enquire now">
        <button class="gv-modal__x" type="button" aria-label="Close"><?php echo gv_icon('close'); ?></button>
        <?php echo gv_enquiry_form(get_query_var('gv_project'), 'gv-modal-form', 'Get a call back'); ?>
    </div>
</div>
<?php wp_footer(); ?>
</body>
</html>
