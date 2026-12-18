<?php
/**
 * Govianu theme – functions.
 */
if (!defined('ABSPATH')) exit;

define('GV_VER', '1.1.0');
define('GV_PHONE', '+918088330330');
define('GV_PHONE_TXT', '+91 80883 30330');
define('GV_WA', '918069156374');
define('GV_EMAIL', 'info@govianu.com');
define('GV_ADDRESS', '#385, 13th Cross Road, beside Bank of Baroda, Sadashivnagar, Aramane Nagar, Bengaluru, Karnataka 560080');
define('GV_MAP', 'https://maps.app.goo.gl/PUSTui9fSVbNQLm98');
define('GV_INSTAGRAM', 'https://www.instagram.com/govianu_official');
define('GV_FACEBOOK', 'https://www.facebook.com/share/1drDFRGycE3j1WZx/');

/* ---------- Setup ---------- */
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    register_nav_menus(['primary' => 'Main menu']);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('gv-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap', [], null);
    wp_enqueue_style('gv-main', get_template_directory_uri() . '/assets/css/main.css', [], GV_VER);
    wp_enqueue_script('gv-main', get_template_directory_uri() . '/assets/js/main.js', [], GV_VER, true);
});

/* ---------- Project data ---------- */
function gv_data() {
    static $d = null;
    if ($d === null) {
        $raw = file_get_contents(get_template_directory() . '/inc/projects.json');
        $d = json_decode($raw ?: '{}', true);
        if (!is_array($d)) $d = [];
        $d += ['projects' => [], 'coming' => [], 'hero' => [], 'featured' => []];
    }
    return $d;
}
function gv_projects($status = '') {
    $all = gv_data()['projects'];
    if (!$status) return $all;
    if ($status === 'land') return array_values(array_filter($all, function ($p) { return $p['cat'] === 'land'; }));
    if ($status === 'commercial') return array_values(array_filter($all, function ($p) { return $p['cat'] === 'commercial'; }));
    return array_values(array_filter($all, function ($p) use ($status) { return $p['status'] === $status; }));
}
function gv_project($slug) {
    foreach (gv_data()['projects'] as $p) if ($p['slug'] === $slug) return $p;
    return null;
}
function gv_img($p, $i = 0, $thumb = false) {
    if (empty($p['images'][$i])) return '';
    $f = $p['images'][$i];
    return get_template_directory_uri() . '/assets/img/projects/' . $p['slug'] . '/' . ($thumb ? 't' : '') . $f;
}
function gv_url($slug = '') {
    return home_url('/projects/' . ($slug ? $slug . '/' : ''));
}
function gv_status_label($s) {
    $m = ['ongoing' => 'Ongoing', 'completed' => 'Completed', 'upcoming' => 'Upcoming'];
    return isset($m[$s]) ? $m[$s] : ucfirst($s);
}
function gv_cat_label($c) {
    $m = ['residential' => 'Residential', 'commercial' => 'Commercial', 'land' => 'Plots & Land', 'estate' => 'Estate & Resort'];
    return isset($m[$c]) ? $m[$c] : ucfirst($c);
}
function gv_wa_link($text = '') {
    return 'https://wa.me/' . GV_WA . ($text ? '?text=' . rawurlencode($text) : '');
}
function gv_map_embed($p) {
    return 'https://maps.google.com/maps?q=' . rawurlencode($p['address']) . '&z=15&output=embed';
}

/* ---------- Routes: /projects/ and /projects/{slug}/ ---------- */
add_action('init', function () {
    add_rewrite_rule('^projects/?$', 'index.php?gv_projects=1', 'top');
    add_rewrite_rule('^projects/(ongoing|completed|upcoming|commercial|land)/?$', 'index.php?gv_projects=1&gv_status=$matches[1]', 'top');
    add_rewrite_rule('^projects/([a-z0-9-]+)/?$', 'index.php?gv_project=$matches[1]', 'top');
    register_post_type('gv_enquiry', [
        'labels' => ['name' => 'Enquiries', 'singular_name' => 'Enquiry', 'menu_name' => 'Website enquiries'],
        'public' => false, 'show_ui' => true, 'show_in_menu' => true, 'menu_icon' => 'dashicons-email-alt',
        'menu_position' => 25, 'supports' => ['title', 'editor'], 'capability_type' => 'post',
        'capabilities' => ['create_posts' => 'do_not_allow'], 'map_meta_cap' => true,
    ]);
});
add_filter('query_vars', function ($v) { $v[] = 'gv_projects'; $v[] = 'gv_project'; $v[] = 'gv_status'; return $v; });

// Rebuild the links on the next page load after switching to this theme.
add_action('after_switch_theme', function () { delete_option('gv_rewrite_ver'); });
// Make sure the rules exist even if the theme was updated with git pull.
add_action('init', function () {
    if (get_option('gv_rewrite_ver') !== GV_VER) {
        flush_rewrite_rules(false);
        update_option('gv_rewrite_ver', GV_VER);
    }
}, 99);

add_filter('template_include', function ($t) {
    if (get_query_var('gv_projects')) return get_template_directory() . '/templates/projects.php';
    $slug = get_query_var('gv_project');
    if ($slug) {
        if (gv_project($slug)) return get_template_directory() . '/templates/project.php';
        global $wp_query;
        $wp_query->set_404();
        status_header(404);
        return get_404_template();
    }
    return $t;
});

// A projects page is not a 404, so WordPress must not send one.
add_action('wp', function () {
    global $wp_query;
    if (get_query_var('gv_projects') || (get_query_var('gv_project') && gv_project(get_query_var('gv_project')))) {
        $wp_query->is_404 = false;
        $wp_query->is_home = false;
        status_header(200);
    }
});

add_filter('pre_get_document_title', function ($title) {
    if (get_query_var('gv_projects')) return 'Projects – Govianu';
    $p = get_query_var('gv_project') ? gv_project(get_query_var('gv_project')) : null;
    if ($p) return $p['name'] . ' – ' . $p['area'] . ' | Govianu';
    return $title;
});

/* ---------- Old links → new pages ---------- */
add_action('template_redirect', function () {
    $path = trim((string) parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH), '/');
    $home = trim(parse_url(home_url('/'), PHP_URL_PATH) ?: '', '/');
    if ($home && strpos($path, $home) === 0) $path = trim(substr($path, strlen($home)), '/');
    $map = [
        'our-projects' => gv_url(),
        'upcoming-projects' => gv_url('upcoming'),
        'createstatues/completed-project' => gv_url('completed'),
        'createstatues/ongoing-projects' => gv_url('ongoing'),
    ];
    if (isset($map[$path])) { wp_safe_redirect($map[$path], 301); exit; }
    if (preg_match('#^properties(?:/([a-z0-9-]+))?/?$#', $path, $m)) {
        $to = gv_url();
        if (!empty($m[1])) {
            foreach (gv_projects() as $p) {
                if ((isset($p['old']) && strpos($m[1], $p['old']) === 0) || $p['slug'] === $m[1]) { $to = gv_url($p['slug']); break; }
            }
        }
        wp_safe_redirect($to, 301);
        exit;
    }
}, 1);

/* ---------- Menu fallback ---------- */
function gv_menu() {
    if (has_nav_menu('primary')) {
        wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'menu_class' => 'gv-nav__list', 'depth' => 2]);
        return;
    }
    $p = gv_url();
    echo '<ul class="gv-nav__list">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Home</a></li>';
    echo '<li class="menu-item-has-children"><a href="' . esc_url($p) . '">Projects</a><ul class="sub-menu">';
    foreach (['ongoing' => 'Ongoing', 'completed' => 'Completed', 'upcoming' => 'Upcoming', 'commercial' => 'Commercial', 'land' => 'Plots & Land'] as $k => $v) {
        echo '<li><a href="' . esc_url(gv_url($k)) . '">' . esc_html($v) . '</a></li>';
    }
    echo '</ul></li>';
    echo '<li><a href="' . esc_url(home_url('/about-us/')) . '">About</a></li>';
    echo '<li><a href="' . esc_url(home_url('/contact-us/')) . '">Contact</a></li>';
    echo '</ul>';
}

/* ---------- Enquiry form ---------- */
function gv_enquiry_form($project = '', $id = 'enquire', $title = 'Enquire now') {
    $path = (string) parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/', PHP_URL_PATH);
    $back = (is_ssl() ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . ($path ?: '/');
    ob_start(); ?>
    <form class="gv-form" id="<?php echo esc_attr($id); ?>" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <h3 class="gv-form__title"><?php echo esc_html($title); ?></h3>
        <p class="gv-form__ok" hidden>Thank you! Our team will call you shortly.</p>
        <p class="gv-form__err" hidden>Please enter your name and a valid 10-digit mobile number.</p>
        <input type="hidden" name="action" value="govianu_enquiry">
        <input type="hidden" name="back" value="<?php echo esc_attr($back); ?>">
        <input type="hidden" name="t" value="<?php echo esc_attr(time()); ?>">
        <div class="gv-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <label><span>Name *</span><input type="text" name="gv_name" required maxlength="80" autocomplete="name"></label>
        <label><span>Mobile number *</span><input type="tel" name="gv_phone" required pattern="[0-9+ ]{10,15}" maxlength="15" autocomplete="tel"></label>
        <label><span>Email</span><input type="email" name="gv_email" maxlength="120" autocomplete="email"></label>
        <label><span>Project</span>
            <select name="gv_project">
                <option value="">Any project</option>
                <?php foreach (gv_projects() as $p) : ?>
                    <option value="<?php echo esc_attr($p['name']); ?>" <?php selected($project, $p['slug']); ?>><?php echo esc_html($p['name'] . ' – ' . $p['area']); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="gv-form__full"><span>Message</span><textarea name="gv_msg" rows="3" maxlength="1000" placeholder="2 BHK / 3 BHK, budget, site visit date..."></textarea></label>
        <button type="submit" class="gv-btn gv-btn--gold">Send enquiry</button>
        <p class="gv-form__note">By submitting, you agree to be contacted by Govianu. <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy policy</a></p>
    </form>
    <?php return ob_get_clean();
}

function gv_handle_enquiry() {
    $back = isset($_POST['back']) ? esc_url_raw(wp_unslash($_POST['back'])) : home_url('/');
    $back = wp_validate_redirect($back, home_url('/'));
    $go = function ($state) use ($back) {
        wp_safe_redirect(strtok($back, '?#') . '#enquiry-' . $state, 303);
        exit;
    };
    // Bots: filled honeypot or posted too fast. Pretend it worked.
    $t = isset($_POST['t']) ? (int) $_POST['t'] : 0;
    if (!empty($_POST['website']) || ($t && time() - $t < 3)) $go('sent');

    $name = sanitize_text_field(wp_unslash($_POST['gv_name'] ?? ''));
    $phone = preg_replace('/[^0-9+]/', '', wp_unslash($_POST['gv_phone'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['gv_email'] ?? ''));
    $project = sanitize_text_field(wp_unslash($_POST['gv_project'] ?? ''));
    $msg = sanitize_textarea_field(wp_unslash($_POST['gv_msg'] ?? ''));
    $digits = preg_replace('/\D/', '', $phone);
    if ($name === '' || strlen($digits) < 10 || strlen($digits) > 13) $go('error');

    // At most 5 enquiries an hour from one address.
    $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
    $key = 'gv_enq_' . md5($ip);
    $n = (int) get_transient($key);
    if ($n >= 5) $go('sent');
    set_transient($key, $n + 1, HOUR_IN_SECONDS);

    $page = isset($_SERVER['HTTP_REFERER']) ? esc_url_raw($_SERVER['HTTP_REFERER']) : $back;
    $lines = [
        'Name: ' . $name,
        'Mobile: ' . $phone,
        'Email: ' . ($email ?: '-'),
        'Project: ' . ($project ?: 'Any'),
        'Message: ' . ($msg ?: '-'),
        'Page: ' . $page,
        'Time: ' . wp_date('d M Y, h:i A'),
    ];
    $body = implode("\n", $lines);
    $id = wp_insert_post([
        'post_type' => 'gv_enquiry', 'post_status' => 'private',
        'post_title' => $name . ' – ' . $phone . ($project ? ' – ' . $project : ''),
        'post_content' => $body,
    ]);
    if ($id && !is_wp_error($id)) {
        update_post_meta($id, 'gv_phone', $phone);
        update_post_meta($id, 'gv_email', $email);
        update_post_meta($id, 'gv_project', $project);
    }
    $headers = ['Content-Type: text/plain; charset=UTF-8'];
    if ($email) $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
    wp_mail(GV_EMAIL, 'New website enquiry: ' . $name . ($project ? ' – ' . $project : ''), $body, $headers);
    $go('sent');
}
add_action('admin_post_nopriv_govianu_enquiry', 'gv_handle_enquiry');
add_action('admin_post_govianu_enquiry', 'gv_handle_enquiry');

// Show phone and project columns in wp-admin → Website enquiries.
add_filter('manage_gv_enquiry_posts_columns', function ($c) {
    return ['cb' => $c['cb'], 'title' => 'Enquiry', 'gv_phone' => 'Mobile', 'gv_project' => 'Project', 'date' => 'Date'];
});
add_action('manage_gv_enquiry_posts_custom_column', function ($col, $id) {
    if ($col === 'gv_phone' || $col === 'gv_project') echo esc_html(get_post_meta($id, $col, true));
}, 10, 2);

/* ---------- Small helpers for templates ---------- */
function gv_card($p) {
    $img = gv_img($p, 0, true);
    $url = gv_url($p['slug']); ?>
    <article class="gv-card" data-status="<?php echo esc_attr($p['status']); ?>" data-cat="<?php echo esc_attr($p['cat']); ?>" data-city="<?php echo esc_attr($p['city']); ?>">
        <a class="gv-card__img" href="<?php echo esc_url($url); ?>">
            <?php if ($img) : ?><img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($p['name']); ?>" loading="lazy"><?php else : ?><span class="gv-card__ph"><?php echo esc_html($p['name']); ?></span><?php endif; ?>
            <span class="gv-badge gv-badge--<?php echo esc_attr($p['status']); ?>"><?php echo esc_html(gv_status_label($p['status'])); ?></span>
        </a>
        <div class="gv-card__body">
            <p class="gv-card__loc"><?php echo esc_html($p['area'] . ', ' . $p['city']); ?></p>
            <h3 class="gv-card__name"><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($p['name']); ?></a></h3>
            <p class="gv-card__tag"><?php echo esc_html($p['config'] ?: $p['type']); ?></p>
            <?php if (!empty($p['price']) && $p['status'] !== 'completed') : ?><p class="gv-card__price"><?php echo esc_html($p['price']); ?></p><?php endif; ?>
            <div class="gv-card__actions">
                <a class="gv-btn gv-btn--line" href="<?php echo esc_url($url); ?>">View details</a>
                <a class="gv-btn gv-btn--gold js-enquire" href="#enquire" data-project="<?php echo esc_attr($p['name']); ?>">Enquire</a>
            </div>
        </div>
    </article>
<?php }

function gv_icon($name) {
    $i = [
        'phone' => '<path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/>',
        'wa' => '<path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.15l-.3-.18-3 .78.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.25-.12-1.47-.72-1.7-.8s-.39-.12-.56.12-.64.8-.78.97-.29.18-.54.06a6.7 6.7 0 0 1-3.3-2.9c-.25-.43.25-.4.71-1.33a.45.45 0 0 0 0-.42c-.06-.12-.56-1.34-.76-1.84s-.4-.42-.56-.43h-.48a.92.92 0 0 0-.67.31 2.8 2.8 0 0 0-.87 2.08 4.9 4.9 0 0 0 1 2.6 11.2 11.2 0 0 0 4.3 3.8c1.6.69 2.2.75 3 .63a2.6 2.6 0 0 0 1.7-1.2 2.1 2.1 0 0 0 .15-1.2c-.06-.11-.23-.17-.48-.29z"/>',
        'mail' => '<path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z"/>',
        'pin' => '<path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/>',
        'ig' => '<path d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 8.2a3.2 3.2 0 1 1 0-6.4 3.2 3.2 0 0 1 0 6.4zM17.3 5.5a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4zM21.9 7.9a5.8 5.8 0 0 0-1.6-4.2A5.8 5.8 0 0 0 16.1 2C14.5 2 9.5 2 7.9 2a5.8 5.8 0 0 0-4.2 1.6A5.8 5.8 0 0 0 2 7.9C2 9.5 2 14.5 2 16.1a5.8 5.8 0 0 0 1.6 4.2A5.8 5.8 0 0 0 7.9 22c1.6 0 6.6 0 8.2 0a5.8 5.8 0 0 0 4.2-1.6 5.8 5.8 0 0 0 1.6-4.2c.1-1.6.1-6.6 0-8.3zm-2.1 10.2a3.3 3.3 0 0 1-1.9 1.9c-1.3.5-4.4.4-5.9.4s-4.6.1-5.9-.4a3.3 3.3 0 0 1-1.9-1.9c-.5-1.3-.4-4.4-.4-5.9s-.1-4.6.4-5.9A3.3 3.3 0 0 1 6.1 4.4C7.4 3.9 10.5 4 12 4s4.6-.1 5.9.4a3.3 3.3 0 0 1 1.9 1.9c.5 1.3.4 4.4.4 5.9s.1 4.6-.4 5.9z"/>',
        'fb' => '<path d="M14 13.5h2.5l1-4H14v-2c0-1 0-2 2-2h1.5V2.1A28 28 0 0 0 14.6 2C11.9 2 10 3.7 10 6.7v2.8H7v4h3V22h4z"/>',
        'check' => '<path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/>',
    ];
    return '<svg class="gv-ic" viewBox="0 0 24 24" aria-hidden="true" fill="currentColor">' . (isset($i[$name]) ? $i[$name] : '') . '</svg>';
}
