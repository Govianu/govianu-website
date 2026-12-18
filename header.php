<?php if (!defined('ABSPATH')) exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0f1b2d">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="gv-topbar">
    <div class="gv-wrap gv-topbar__in">
        <span>Building in Bengaluru since 2010 · 1 million+ sq ft delivered</span>
        <span class="gv-topbar__links">
            <a href="tel:<?php echo esc_attr(GV_PHONE); ?>"><?php echo gv_icon('phone'); ?> <?php echo esc_html(GV_PHONE_TXT); ?></a>
            <a href="mailto:<?php echo esc_attr(GV_EMAIL); ?>"><?php echo gv_icon('mail'); ?> <?php echo esc_html(GV_EMAIL); ?></a>
        </span>
    </div>
</div>
<header class="gv-header" id="top">
    <div class="gv-wrap gv-header__in">
        <a class="gv-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Govianu home">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/logo.png'); ?>" alt="Govianu" width="190" height="40">
        </a>
        <nav class="gv-nav" id="gv-nav" aria-label="Main">
            <?php gv_menu(); ?>
        </nav>
        <a class="gv-btn gv-btn--gold gv-header__cta js-enquire" href="#enquire">Enquire now</a>
        <button class="gv-burger" type="button" aria-label="Menu" aria-controls="gv-nav" aria-expanded="false"><span></span><span></span><span></span></button>
    </div>
</header>
<main id="main">
