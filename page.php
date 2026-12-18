<?php
if (!defined('ABSPATH')) exit;
get_header();
while (have_posts()) : the_post(); ?>
<section class="gv-pagehead">
    <div class="gv-wrap">
        <p class="gv-crumbs"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / <?php the_title(); ?></p>
        <h1><?php the_title(); ?></h1>
    </div>
</section>
<section>
    <div class="gv-wrap gv-content">
        <?php the_content(); ?>
    </div>
</section>
<?php endwhile;
get_footer();
