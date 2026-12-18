<?php
if (!defined('ABSPATH')) exit;
get_header(); ?>
<section class="gv-pagehead">
    <div class="gv-wrap"><h1>Page not found</h1><p>The page you are looking for has moved.</p></div>
</section>
<section class="gv-sec gv-sec--tight">
    <div class="gv-wrap gv-center">
        <a class="gv-btn gv-btn--gold" href="<?php echo esc_url(gv_url()); ?>">See all projects</a>
        <a class="gv-btn gv-btn--line" href="<?php echo esc_url(home_url('/')); ?>">Go to home page</a>
    </div>
</section>
<?php get_footer();
