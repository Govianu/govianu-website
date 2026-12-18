<?php if (!defined('ABSPATH')) exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#ffffff">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="gv-header" id="top">
    <div class="gv-wrap gv-header__in">
        <a class="gv-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Govianu home">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/logo.png'); ?>" alt="Govianu" width="200" height="42">
            <span>Building trust since 2010</span>
        </a>
        <nav class="gv-nav" id="gv-nav" aria-label="Main">
            <?php gv_menu(); ?>
        </nav>
        <div class="gv-header__tools">
            <div class="gv-callus">
                <a class="gv-callus__main" href="tel:<?php echo esc_attr(GV_PHONE); ?>">CALL US<small><?php echo esc_html(GV_PHONE_TXT); ?></small></a>
                <button type="button" class="gv-callus__toggle" aria-label="More contact options" aria-expanded="false"><?php echo gv_icon('chev'); ?></button>
                <div class="gv-callus__menu">
                    <a href="tel:<?php echo esc_attr(GV_PHONE); ?>"><?php echo gv_icon('phone'); ?><span><small>Sales enquiries</small><?php echo esc_html(GV_PHONE_TXT); ?></span></a>
                    <a href="<?php echo esc_url(gv_wa_link('Hi Govianu, I would like to know about your projects.')); ?>" target="_blank" rel="noopener"><?php echo gv_icon('wa'); ?><span><small>WhatsApp chat</small><?php echo esc_html(GV_WA_TXT); ?></span></a>
                    <a href="mailto:<?php echo esc_attr(GV_EMAIL); ?>"><?php echo gv_icon('mail'); ?><span><small>Email</small><?php echo esc_html(GV_EMAIL); ?></span></a>
                </div>
            </div>
            <button type="button" class="gv-iconbtn js-voice" aria-label="Search by voice" hidden><svg class="gv-ic" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 15a3 3 0 0 0 3-3V5a3 3 0 0 0-6 0v7a3 3 0 0 0 3 3zm5-3a5 5 0 0 1-10 0H5a7 7 0 0 0 6 6.9V22h2v-3.1A7 7 0 0 0 19 12z"/></svg></button>
            <button type="button" class="gv-searchbtn js-search-open" aria-label="Search projects"><?php echo gv_icon('search'); ?><span>Search</span></button>
            <button type="button" class="gv-burger js-drawer-open" aria-label="Menu" aria-controls="gv-drawer" aria-expanded="false"><span></span><span></span><span></span></button>
        </div>
    </div>
</header>

<div class="gv-drawer" id="gv-drawer" hidden>
    <div class="gv-drawer__panel">
        <button type="button" class="gv-drawer__x js-drawer-close" aria-label="Close menu"><?php echo gv_icon('close'); ?></button>
        <img class="gv-drawer__logo" src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/logo.png'); ?>" alt="Govianu" width="160" height="34">
        <?php gv_menu(); ?>
        <div class="gv-drawer__contact">
            <a class="gv-btn gv-btn--gold" href="tel:<?php echo esc_attr(GV_PHONE); ?>"><?php echo gv_icon('phone'); ?> <?php echo esc_html(GV_PHONE_TXT); ?></a>
            <a class="gv-btn gv-btn--wa" href="<?php echo esc_url(gv_wa_link()); ?>" target="_blank" rel="noopener"><?php echo gv_icon('wa'); ?> WhatsApp</a>
        </div>
    </div>
</div>

<div class="gv-search" id="gv-search" hidden>
    <div class="gv-search__box" role="dialog" aria-modal="true" aria-label="Search projects">
        <div class="gv-search__field"><?php echo gv_icon('search'); ?><input type="search" class="js-search-input" placeholder="Search by project, area or city – e.g. Sahakar Nagar, Mysuru, 3 BHK" autocomplete="off"><button type="button" class="js-search-close" aria-label="Close search"><?php echo gv_icon('close'); ?></button></div>
        <div class="gv-search__results js-search-results"></div>
    </div>
</div>
<main id="main">
