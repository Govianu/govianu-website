<?php
if (!defined('ABSPATH')) exit;
get_header(); ?>
<section class="gv-pagehead">
    <div class="gv-wrap"><h1><?php echo is_search() ? 'Search results' : esc_html(wp_strip_all_tags(get_the_archive_title() ?: get_bloginfo('name'))); ?></h1></div>
</section>
<section class="gv-sec gv-sec--tight">
    <div class="gv-wrap gv-content">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article class="gv-post">
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <?php if (is_singular()) the_content(); else the_excerpt(); ?>
            </article>
        <?php endwhile; the_posts_pagination(); else : ?>
            <p>Nothing found. <a href="<?php echo esc_url(gv_url()); ?>">See our projects</a>.</p>
        <?php endif; ?>
    </div>
</section>
<?php get_footer();
