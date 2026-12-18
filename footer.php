<?php if (!defined('ABSPATH')) exit; ?>
</main>
<footer class="gv-footer">
    <div class="gv-wrap gv-footer__grid">
        <div>
            <img class="gv-footer__logo" src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/logo.png'); ?>" alt="Govianu" width="190" height="40" loading="lazy">
            <p>Boutique homes, commercial spaces and land investments across Bengaluru, Mysuru and Karnataka – built with care since 2010.</p>
            <div class="gv-social">
                <a href="<?php echo esc_url(GV_INSTAGRAM); ?>" target="_blank" rel="noopener" aria-label="Instagram"><?php echo gv_icon('ig'); ?></a>
                <a href="<?php echo esc_url(GV_FACEBOOK); ?>" target="_blank" rel="noopener" aria-label="Facebook"><?php echo gv_icon('fb'); ?></a>
                <a href="<?php echo esc_url(gv_wa_link('Hi Govianu, I would like to know about your projects.')); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo gv_icon('wa'); ?></a>
            </div>
        </div>
        <div>
            <h4>Projects</h4>
            <ul>
                <li><a href="<?php echo esc_url(gv_url() . '?status=ongoing'); ?>">Ongoing projects</a></li>
                <li><a href="<?php echo esc_url(gv_url() . '?status=completed'); ?>">Completed projects</a></li>
                <li><a href="<?php echo esc_url(gv_url() . '?status=upcoming'); ?>">Upcoming projects</a></li>
                <li><a href="<?php echo esc_url(gv_url() . '?status=commercial'); ?>">Commercial spaces</a></li>
                <li><a href="<?php echo esc_url(gv_url() . '?status=land'); ?>">Plots & land</a></li>
            </ul>
        </div>
        <div>
            <h4>Company</h4>
            <ul>
                <li><a href="<?php echo esc_url(home_url('/about-us/')); ?>">About us</a></li>
                <li><a href="<?php echo esc_url(home_url('/jv-property/')); ?>">Joint venture</a></li>
                <li><a href="<?php echo esc_url(home_url('/investment-partnership-opportunities/')); ?>">Investment partnership</a></li>
                <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact us</a></li>
                <li><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy policy</a></li>
            </ul>
        </div>
        <div>
            <h4>Get in touch</h4>
            <ul class="gv-footer__contact">
                <li><a href="tel:<?php echo esc_attr(GV_PHONE); ?>"><?php echo gv_icon('phone'); ?> <?php echo esc_html(GV_PHONE_TXT); ?></a></li>
                <li><a href="<?php echo esc_url(gv_wa_link()); ?>" target="_blank" rel="noopener"><?php echo gv_icon('wa'); ?> WhatsApp chat</a></li>
                <li><a href="mailto:<?php echo esc_attr(GV_EMAIL); ?>"><?php echo gv_icon('mail'); ?> <?php echo esc_html(GV_EMAIL); ?></a></li>
                <li><a href="<?php echo esc_url(GV_MAP); ?>" target="_blank" rel="noopener"><?php echo gv_icon('pin'); ?> <?php echo esc_html(GV_ADDRESS); ?></a></li>
            </ul>
        </div>
    </div>
    <div class="gv-footer__bottom">
        <div class="gv-wrap">© <?php echo esc_html(date('Y')); ?> Govianu. All rights reserved. · Prices and availability are subject to change; our sales team confirms the details.</div>
    </div>
</footer>

<div class="gv-sticky" aria-label="Quick contact">
    <a class="gv-sticky__call" href="tel:<?php echo esc_attr(GV_PHONE); ?>"><?php echo gv_icon('phone'); ?><span>Call</span></a>
    <a class="gv-sticky__wa" href="<?php echo esc_url(gv_wa_link('Hi Govianu, I would like to know about your projects.')); ?>" target="_blank" rel="noopener"><?php echo gv_icon('wa'); ?><span>WhatsApp</span></a>
    <a class="gv-sticky__enq js-enquire" href="#enquire"><?php echo gv_icon('mail'); ?><span>Enquire</span></a>
</div>

<div class="gv-modal" id="gv-modal" hidden>
    <div class="gv-modal__box" role="dialog" aria-modal="true" aria-label="Enquire now">
        <button class="gv-modal__x" type="button" aria-label="Close">×</button>
        <?php echo gv_enquiry_form(get_query_var('gv_project'), 'gv-modal-form', 'Get a call back'); ?>
    </div>
</div>
<?php wp_footer(); ?>
</body>
</html>
