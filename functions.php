<?php
/**
 * Govianu theme – functions.
 * Note: the server firewall blocks any page link with a "?", so every link here is a plain path
 * (/projects/ongoing/) and filters live after a "#".
 */
if (!defined('ABSPATH')) exit;

define('GV_VER', '2.8.0');
define('GV_PHONE', '+918088330330');
define('GV_PHONE_TXT', '+91 80883 30330');
define('GV_WA', '918069156374');
define('GV_WA_TXT', '+91 80691 56374');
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
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('gv-fonts', 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700;800&display=swap', [], null);
    wp_enqueue_style('gv-main', get_template_directory_uri() . '/assets/dist/' . GV_VER . '/main.css', [], null);
    wp_enqueue_script('gv-main', get_template_directory_uri() . '/assets/dist/' . GV_VER . '/main.js', [], null, true);
    // Small list for the search box in the header.
    $list = array_map(function ($p) {
        return ['n' => $p['name'], 'a' => gv_where($p), 's' => gv_status_label($p['status']), 'u' => gv_url($p['slug']), 'i' => gv_img($p, 0, true)];
    }, gv_projects());
    wp_add_inline_script('gv-main', 'window.GV_PROJECTS=' . wp_json_encode($list) . ';', 'before');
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
    if (in_array($status, ['residential', 'commercial', 'land', 'estate'], true)) {
        return array_values(array_filter($all, function ($p) use ($status) { return $p['cat'] === $status; }));
    }
    return array_values(array_filter($all, function ($p) use ($status) { return $p['status'] === $status; }));
}
function gv_project($slug) {
    foreach (gv_data()['projects'] as $p) if ($p['slug'] === $slug) return $p;
    return null;
}
function gv_img($p, $i = 0, $thumb = false) {
    if (empty($p['images'][$i])) return '';
    return get_template_directory_uri() . '/assets/img/projects/' . $p['slug'] . '/' . ($thumb ? 't' : '') . $p['images'][$i];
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
// "Belagumba, Tumakuru" – no second city when the area already names it.
function gv_where($p) {
    return stripos($p['area'], $p['city']) !== false ? $p['area'] : $p['area'] . ', ' . $p['city'];
}
function gv_wa_link($text = '') {
    return 'https://wa.me/' . GV_WA . ($text ? '?text=' . rawurlencode($text) : '');
}
function gv_map_embed($p) {
    return 'https://maps.google.com/maps?q=' . rawurlencode($p['address']) . '&z=15&output=embed';
}
// City tabs shown on the home page and the projects page.
function gv_cities() {
    return ['Bengaluru' => 'bengaluru', 'Mysuru' => 'mysuru', 'Chikmagalur' => 'chikmagalur', 'Tumakuru' => 'tumakuru'];
}
function gv_money($lakhs) {
    if ($lakhs >= 100) return '₹' . rtrim(rtrim(number_format($lakhs / 100, 2), '0'), '.') . ' Cr';
    return '₹' . rtrim(rtrim(number_format($lakhs, 1), '0'), '.') . ' L';
}
// Short price for cards: a written total if there is one, else the rate as written.
function gv_price_short($p) {
    if (empty($p['price'])) return '';
    if (!empty($p['pmin'])) {
        $t = gv_money($p['pmin']);
        if (!empty($p['pmax']) && $p['pmax'] > $p['pmin']) $t .= ' – ' . gv_money($p['pmax']);
        if (stripos($p['price'], 'acre') !== false) $t .= ' / acre';
        elseif (stripos($p['price'], 'onwards') !== false) $t .= ' onwards';
        return $t;
    }
    $t = preg_replace('/\s*\+.*$/', '', $p['price']);
    return preg_replace('/\s*\((base price|sale)\)/i', '', $t);
}
function gv_ventures() {
    return [
        ['name' => 'JV Properties', 'url' => 'https://jvprop.com/', 'tag' => 'Joint development', 'text' => 'Own land in Bengaluru? Partner with us in a joint venture – we design, approve, build and sell, and you share in the value.'],
        ['name' => 'RentMySite.ai', 'url' => 'https://rentmysite.ai/', 'tag' => 'Earn from idle space', 'text' => 'List a vacant site, terrace, godown or shed for free. We plan, build and run it as a multi-use site – you keep the title and earn every month.'],
        ['name' => 'PartnerMyBusiness.ai', 'url' => 'https://partnermybusiness.ai/', 'tag' => 'Business partnerships', 'text' => 'Restaurants, cafés, salons, hotels and other businesses earn new revenue from their space and customers through vetted partners.'],
    ];
}

/* ---------- Routes ---------- */
function gv_filter_words() {
    return ['ongoing', 'completed', 'upcoming', 'residential', 'commercial', 'land', 'estate', 'bengaluru', 'mysuru', 'chikmagalur', 'tumakuru'];
}
add_action('init', function () {
    add_rewrite_rule('^projects/?$', 'index.php?gv_projects=1', 'top');
    add_rewrite_rule('^projects/(' . implode('|', gv_filter_words()) . ')/?$', 'index.php?gv_projects=1&gv_status=$matches[1]', 'top');
    add_rewrite_rule('^projects/([a-z0-9-]+)/?$', 'index.php?gv_project=$matches[1]', 'top');
    register_post_type('gv_enquiry', [
        'labels' => ['name' => 'Enquiries', 'singular_name' => 'Enquiry', 'menu_name' => 'Website enquiries'],
        'public' => false, 'show_ui' => true, 'show_in_menu' => true, 'menu_icon' => 'dashicons-email-alt',
        'menu_position' => 25, 'supports' => ['title', 'editor'], 'capability_type' => 'post',
        'capabilities' => ['create_posts' => 'do_not_allow'], 'map_meta_cap' => true,
    ]);
});
add_filter('query_vars', function ($v) { $v[] = 'gv_projects'; $v[] = 'gv_project'; $v[] = 'gv_status'; return $v; });

// Rebuild the links on the next page load after switching to this theme or updating it.
add_action('after_switch_theme', function () { delete_option('gv_rewrite_ver'); });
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
add_filter('body_class', function ($c) {
    if (get_query_var('gv_projects')) $c[] = 'gv-is-projects';
    if (get_query_var('gv_project')) $c[] = 'gv-is-project';
    return $c;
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

/* ---------- Menu ---------- */
function gv_menu_current() {
    if (is_front_page()) return 'home';
    $f = sanitize_key(get_query_var('gv_status'));
    $pg = get_query_var('gv_project') ? gv_project(get_query_var('gv_project')) : null;
    if ($pg) $f = $pg['cat'];
    if (get_query_var('gv_projects') || $pg) {
        if (in_array($f, ['commercial', 'land'], true)) return $f;
        if ($f === 'estate') return 'investors';
        return 'residential';
    }
    if (is_page(['investment-partnership-opportunities', 'jv-property'])) return 'investors';
    if (is_page('about-us')) return 'about';
    if (is_page('contact-us')) return 'contact';
    return '';
}
function gv_menu() {
    $ext = ' target="_blank" rel="noopener"';
    $cur = gv_menu_current();
    $li = function ($url, $text, $attr = '') { return '<li><a href="' . esc_url($url) . '"' . $attr . '>' . esc_html($text) . '</a></li>'; };
    $top = function ($key, $cls = '') use ($cur) {
        $c = trim($cls . ($key === $cur ? ' is-current' : ''));
        return '<li' . ($c ? ' class="' . $c . '"' : '') . '>';
    };
    $aria = function ($key) use ($cur) { return $key === $cur ? ' aria-current="page"' : ''; };
    echo '<ul class="gv-nav__list">';
    echo $top('home') . '<a href="' . esc_url(home_url('/')) . '"' . $aria('home') . '>Home</a></li>';
    echo $top('residential', 'has-sub') . '<a href="' . esc_url(gv_url('residential')) . '"' . $aria('residential') . '>Residential</a><ul class="sub-menu">';
    echo $li(gv_url('ongoing'), 'Ongoing projects') . $li(gv_url('upcoming'), 'Upcoming projects') . $li(gv_url('completed'), 'Completed projects');
    foreach (gv_cities() as $c => $s) echo $li(gv_url($s), 'Projects in ' . $c);
    echo '</ul></li>';
    echo $top('commercial') . '<a href="' . esc_url(gv_url('commercial')) . '"' . $aria('commercial') . '>Commercial</a></li>';
    echo $top('land') . '<a href="' . esc_url(gv_url('land')) . '"' . $aria('land') . '>Plots &amp; Land</a></li>';
    echo '<li class="has-sub"><a href="' . esc_url(home_url('/#ventures')) . '">Our Ventures</a><ul class="sub-menu">';
    foreach (gv_ventures() as $v) echo $li($v['url'], $v['name'], $ext);
    echo '</ul></li>';
    echo $top('investors', 'has-sub') . '<a href="' . esc_url(home_url('/investment-partnership-opportunities/')) . '"' . $aria('investors') . '>Investors</a><ul class="sub-menu">';
    echo $li(home_url('/investment-partnership-opportunities/'), 'Investment partnership');
    echo $li(gv_url('svaasa'), 'Coffee estate, Chikmagalur');
    echo $li(home_url('/jv-property/'), 'Joint venture with land owners');
    echo '</ul></li>';
    echo $top('about', 'gv-nav__more') . '<a href="' . esc_url(home_url('/about-us/')) . '"' . $aria('about') . '>About</a></li>';
    echo $top('contact', 'gv-nav__more') . '<a href="' . esc_url(home_url('/contact-us/')) . '"' . $aria('contact') . '>Contact</a></li>';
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


/* ---------- Project card ---------- */
function gv_card($p) {
    $img = gv_img($p, 0, true);
    $url = gv_url($p['slug']);
    $price = gv_price_short($p);
    $q = strtolower(implode(' ', array_filter([$p['name'], $p['area'], $p['address'], $p['city'], $p['config'], implode(' ', $p['bhk']), $p['type'], gv_cat_label($p['cat']), gv_status_label($p['status']), $p['handover']]))); ?>
    <article class="gv-card" data-q="<?php echo esc_attr($q); ?>" data-status="<?php echo esc_attr($p['status']); ?>" data-cat="<?php echo esc_attr($p['cat']); ?>" data-city="<?php echo esc_attr($p['city']); ?>" data-hand="<?php echo esc_attr($p['handover']); ?>" data-bhk="<?php echo esc_attr(implode('|', $p['bhk'])); ?>" data-pmin="<?php echo esc_attr($p['pmin']); ?>" data-pmax="<?php echo esc_attr($p['pmax']); ?>" data-avail="<?php echo $p['available'] ? '1' : '0'; ?>">
        <a class="gv-card__img" href="<?php echo esc_url($url); ?>" tabindex="-1">
            <?php if ($img) : ?><img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($p['name']); ?>" loading="lazy">
            <?php else : ?><span class="gv-card__ph"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/logo.png'); ?>" alt="" loading="lazy"><b><?php echo esc_html($p['area']); ?></b><i><?php echo esc_html($p['status'] === 'upcoming' ? 'Launching soon' : 'Photos coming soon'); ?></i></span><?php endif; ?>
            <?php if (!empty($p['ai'])) : ?><span class="gv-card__ai">Representative image</span><?php endif; ?>
            <span class="gv-ribbon gv-ribbon--<?php echo esc_attr($p['status']); ?>"><?php echo esc_html(gv_status_label($p['status'])); ?></span>
            <?php if ($p['handover'] && $p['handover'] !== 'Delivered') : ?><span class="gv-card__hand"><?php echo esc_html($p['handover']); ?></span><?php endif; ?>
        </a>
        <div class="gv-card__body">
            <h3 class="gv-card__name"><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($p['name']); ?></a></h3>
            <p class="gv-card__price"><?php echo esc_html($price ?: ($p['handover'] === 'Delivered' ? 'Delivered & handed over' : 'Price on request')); ?></p>
            <ul class="gv-card__meta">
                <li><?php echo gv_icon('pin'); ?> <?php echo esc_html(gv_where($p)); ?></li>
                <li><?php echo gv_icon('home'); ?> <?php echo esc_html($p['config'] ?: ($p['bhk'] ? implode(', ', $p['bhk']) : $p['type'])); ?></li>
            </ul>
            <div class="gv-card__actions">
                <a class="gv-btn gv-btn--dark" href="<?php echo esc_url($url); ?>">View details</a>
                <a class="gv-btn gv-btn--gold js-enquire" href="#enquire" data-project="<?php echo esc_attr($p['name']); ?>">Enquire</a>
            </div>
        </div>
    </article>
<?php }

/* ---------- Project finder: city tabs + filters + cards ---------- */
function gv_finder($init = '', $title = 'Find a Home That Fits Your Life') {
    $all = gv_projects();
    $order = ['ongoing' => 0, 'upcoming' => 1, 'completed' => 2];
    usort($all, function ($a, $b) use ($order) {
        $x = ($b['available'] <=> $a['available']);
        if ($x) return $x;
        $x = (count($b['images']) > 0) <=> (count($a['images']) > 0);
        if ($x) return $x;
        return $order[$a['status']] <=> $order[$b['status']];
    });
    $cities = gv_cities();
    $initCity = '';
    foreach ($cities as $c => $s) if ($s === $init) $initCity = $c;
    $initStatus = in_array($init, ['ongoing', 'completed', 'upcoming'], true) ? $init : '';
    $initCat = in_array($init, ['residential', 'commercial', 'land', 'estate'], true) ? $init : '';
    // Listing pages open on completed projects first (when there are any); visitors switch with the chips.
    if ($init && !$initStatus) {
        foreach ($all as $p) {
            if ($p['status'] !== 'completed') continue;
            if (($initCat && $p['cat'] === $initCat) || ($initCity && $p['city'] === $initCity)) { $initStatus = 'completed'; break; }
        }
    }
 ?>
    <section class="gv-finder" id="projects" data-base="<?php echo esc_attr(gv_url()); ?>" data-city="<?php echo esc_attr($initCity); ?>" data-status="<?php echo esc_attr($initStatus); ?>" data-cat="<?php echo esc_attr($initCat); ?>">
        <div class="gv-wrap">
            <?php if ($title) : $ht = $init ? 'h1' : 'h2'; ?><<?php echo $ht; ?> class="gv-finder__title gv-reveal"><?php echo esc_html($title); ?></<?php echo $ht; ?>><?php endif; ?>
            <form class="gv-fsearch gv-reveal" role="search" onsubmit="return false">
                <?php echo gv_icon('search'); ?>
                <input type="search" class="js-fq" placeholder="Search by project, area, city or BHK – e.g. Sahakar Nagar, Mysuru, 3 BHK" aria-label="Search projects" autocomplete="off">
                <button type="submit" class="gv-btn gv-btn--gold js-fsearch">Search</button>
            </form>
            <div class="gv-chips" role="tablist" aria-label="Project status">
                <?php foreach (['completed' => 'Completed', 'ongoing' => 'Ongoing', 'upcoming' => 'Upcoming', '' => 'All'] as $k => $v) : ?>
                    <button type="button" role="tab" data-status="<?php echo esc_attr($k); ?>"><?php echo esc_html($v); ?> <span class="js-chipn"></span></button>
                <?php endforeach; ?>
            </div>
            <div class="gv-finder__bar">
                <p><strong class="js-fcount"><?php echo count($all); ?></strong> projects <span class="js-fwhere"></span></p>
                <label class="gv-switch"><input type="checkbox" class="js-favail"> <span></span> Available only</label>
                <button type="button" class="gv-link js-freset" hidden>Show all</button>
            </div>
            <div class="gv-grid js-fgrid">
                <?php foreach ($all as $p) gv_card($p); ?>
            </div>
            <p class="gv-empty" hidden>No projects match your search. <button type="button" class="gv-link js-freset">Show all projects</button></p>
            <p class="gv-center"><button type="button" class="gv-btn gv-btn--outline js-fmore">Load more projects</button></p>
        </div>
    </section>
<?php }

function gv_icon($name) {
    $i = [
        'phone' => '<path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/>',
        'wa' => '<path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.15l-.3-.18-3 .78.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.25-.12-1.47-.72-1.7-.8s-.39-.12-.56.12-.64.8-.78.97-.29.18-.54.06a6.7 6.7 0 0 1-3.3-2.9c-.25-.43.25-.4.71-1.33a.45.45 0 0 0 0-.42c-.06-.12-.56-1.34-.76-1.84s-.4-.42-.56-.43h-.48a.92.92 0 0 0-.67.31 2.8 2.8 0 0 0-.87 2.08 4.9 4.9 0 0 0 1 2.6 11.2 11.2 0 0 0 4.3 3.8c1.6.69 2.2.75 3 .63a2.6 2.6 0 0 0 1.7-1.2 2.1 2.1 0 0 0 .15-1.2c-.06-.11-.23-.17-.48-.29z"/>',
        'mail' => '<path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z"/>',
        'pin' => '<path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/>',
        'ig' => '<path d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 8.2a3.2 3.2 0 1 1 0-6.4 3.2 3.2 0 0 1 0 6.4zM17.3 5.5a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4zM21.9 7.9a5.8 5.8 0 0 0-1.6-4.2A5.8 5.8 0 0 0 16.1 2C14.5 2 9.5 2 7.9 2a5.8 5.8 0 0 0-4.2 1.6A5.8 5.8 0 0 0 2 7.9C2 9.5 2 14.5 2 16.1a5.8 5.8 0 0 0 1.6 4.2A5.8 5.8 0 0 0 7.9 22c1.6 0 6.6 0 8.2 0a5.8 5.8 0 0 0 4.2-1.6 5.8 5.8 0 0 0 1.6-4.2c.1-1.6.1-6.6 0-8.3zm-2.1 10.2a3.3 3.3 0 0 1-1.9 1.9c-1.3.5-4.4.4-5.9.4s-4.6.1-5.9-.4a3.3 3.3 0 0 1-1.9-1.9c-.5-1.3-.4-4.4-.4-5.9s-.1-4.6.4-5.9A3.3 3.3 0 0 1 6.1 4.4C7.4 3.9 10.5 4 12 4s4.6-.1 5.9.4a3.3 3.3 0 0 1 1.9 1.9c.5 1.3.4 4.4.4 5.9s.1 4.6-.4 5.9z"/>',
        'fb' => '<path d="M14 13.5h2.5l1-4H14v-2c0-1 0-2 2-2h1.5V2.1A28 28 0 0 0 14.6 2C11.9 2 10 3.7 10 6.7v2.8H7v4h3V22h4z"/>',
        'home' => '<path d="M12 3 2 11h3v9h5v-6h4v6h5v-9h3z"/>',
        'search' => '<path d="M15.5 14h-.8l-.3-.3A6.5 6.5 0 1 0 14 15.5l.3.3v.8l5 5 1.5-1.5zm-6 0a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9z"/>',
        'menu' => '<path d="M3 6h18v2H3zm0 5h18v2H3zm0 5h18v2H3z"/>',
        'chev' => '<path d="M7.4 8.6 12 13.2l4.6-4.6L18 10l-6 6-6-6z"/>',
        'close' => '<path d="M19 6.4 17.6 5 12 10.6 6.4 5 5 6.4 10.6 12 5 17.6 6.4 19 12 13.4 17.6 19 19 17.6 13.4 12z"/>',
        'chat' => '<path d="M20 2H4a2 2 0 0 0-2 2v18l4-4h14a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zM7 9h10v2H7zm6 5H7v-2h6zm4-6H7V6h10z"/>',
        'arrow' => '<path d="M12 4 10.6 5.4 16.2 11H4v2h12.2l-5.6 5.6L12 20l8-8z"/>',
        'form' => '<path d="M19 3h-4.2A3 3 0 0 0 12 1a3 3 0 0 0-2.8 2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm-7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm2 14H7v-2h7zm3-4H7v-2h10zm0-4H7V7h10z"/>',
        'left' => '<path d="M15.4 7.4 14 6l-6 6 6 6 1.4-1.4L10.8 12z"/>',
        'right' => '<path d="M8.6 16.6 10 18l6-6-6-6-1.4 1.4 4.6 4.6z"/>',
        'check' => '<path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/>',
    ];
    return '<svg class="gv-ic" viewBox="0 0 24 24" aria-hidden="true" fill="currentColor">' . (isset($i[$name]) ? $i[$name] : '') . '</svg>';
}


/* ---------- Hero slideshow (home + every project listing tab) ---------- */
function gv_hero_home_slides() {
    $out = [];
    foreach (gv_data()['hero'] as $h) {
        list($slug, $n) = array_pad(explode(':', $h), 2, '1');
        $p = gv_project($slug);
        $img = $p ? gv_img($p, max(0, (int) $n - 1)) : '';
        if ($img) $out[] = [$p, $img];
    }
    return $out;
}
function gv_hero_filter_slides($f, $max = 6) {
    $city = '';
    foreach (gv_cities() as $c => $s) if ($s === $f) $city = $c;
    $list = array_values(array_filter(gv_data()['projects'], function ($p) use ($f, $city) {
        if (empty($p['images']) || !empty($p['lowres'])) return false;
        if (!$f) return true;
        if ($city) return $p['city'] === $city;
        if (in_array($f, ['residential', 'commercial', 'land', 'estate'], true)) return $p['cat'] === $f;
        return $p['status'] === $f;
    }));
    $heroIdx = [];
    foreach (gv_data()['hero'] as $h) { list($s, $n) = array_pad(explode(':', $h), 2, '1'); $heroIdx[$s] = max(0, (int) $n - 1); }
    $rank = function ($p) use ($heroIdx) {
        $r = 0;
        if (!empty($p['ai'])) $r += 100;              // real photos first
        if (!isset($heroIdx[$p['slug']])) $r += 10;   // featured projects first
        $r += ['ongoing' => 0, 'completed' => 1, 'upcoming' => 2][$p['status']] ?? 3;
        if (empty($p['available'])) $r += 5;
        return $r;
    };
    usort($list, function ($a, $b) use ($rank) { return $rank($a) <=> $rank($b); });
    $out = [];
    foreach (array_slice($list, 0, $max) as $p) {
        $i = isset($heroIdx[$p['slug']]) ? $heroIdx[$p['slug']] : 0;
        $img = gv_img($p, $i) ?: gv_img($p, 0);
        if ($img) $out[] = [$p, $img];
    }
    return $out ?: gv_hero_home_slides();
}
function gv_project_slides($p) {
    $out = [];
    $n = min(3, count($p['images']));
    for ($i = 0; $i < $n; $i++) $out[] = [$p, gv_img($p, $i), true];
    $others = array_values(array_filter(gv_data()['projects'], function ($x) use ($p) {
        return $x['slug'] !== $p['slug'] && !empty($x['images']) && empty($x['ai']) && empty($x['lowres']) && $x['available'];
    }));
    usort($others, function ($a, $b) use ($p) {
        $sa = ($a['city'] === $p['city'] ? 0 : 2) + ($a['cat'] === $p['cat'] ? 0 : 1);
        $sb = ($b['city'] === $p['city'] ? 0 : 2) + ($b['cat'] === $p['cat'] ? 0 : 1);
        return $sa <=> $sb;
    });
    foreach (array_slice($others, 0, 5) as $x) $out[] = [$x, gv_img($x, 0), false];
    return $out;
}
function gv_hero($slides) {
    $total = count($slides);
    $h1done = false;
    ?>
<section class="gv-hero" aria-label="Featured projects" aria-roledescription="carousel">
    <div class="gv-hero__track">
    <?php foreach ($slides as $i => $s) :
        $p = $s[0]; $img = $s[1]; $self = !empty($s[2]);
        $tag = ($self && !$h1done) ? 'h1' : 'h2'; if ($tag === 'h1') $h1done = true;
        $kick = gv_status_label($p['status']) . ($self && !empty($p['handover']) && $p['handover'] !== gv_status_label($p['status']) ? ' · ' . $p['handover'] : '') . ' · ' . gv_where($p);
        $href = $self ? '#gallery' : gv_url($p['slug']);
    ?>
        <div class="gv-hero__slide<?php echo $i === 0 ? ' is-on' : ''; ?>">
            <div class="gv-hero__bg" style="background-image:url('<?php echo esc_url($img); ?>')"></div>
            <a class="gv-hero__link" href="<?php echo esc_url($href); ?>" aria-label="<?php echo esc_attr($p['name']); ?>" tabindex="-1"></a>
            <div class="gv-wrap gv-hero__text">
                <span class="gv-hero__kicker"><?php echo esc_html($kick); ?></span>
                <<?php echo $tag; ?> class="gv-hero__title"><?php echo esc_html($p['name']); ?></<?php echo $tag; ?>>
                <p><?php echo esc_html($p['tagline']); ?></p>
                <?php $pr = gv_price_short($p); if ($pr) : ?><p class="gv-hero__price"><?php echo esc_html($pr); ?></p><?php endif; ?>
                <div class="gv-hero__btns">
                <?php if ($self) : ?>
                    <a class="gv-btn gv-btn--gold gv-btn--lg js-enquire" href="#enquire" data-project="<?php echo esc_attr($p['name']); ?>">Book a site visit</a>
                    <a class="gv-btn gv-btn--glass gv-btn--lg" href="<?php echo esc_url(gv_wa_link('Hi Govianu, I am interested in ' . $p['name'] . ' (' . $p['area'] . '). Please share details.')); ?>" target="_blank" rel="noopener"><?php echo gv_icon('wa'); ?> WhatsApp</a>
                    <a class="gv-btn gv-btn--glass gv-btn--lg" href="tel:<?php echo esc_attr(GV_PHONE); ?>"><?php echo gv_icon('phone'); ?> Call <?php echo esc_html(GV_PHONE_TXT); ?></a>
                <?php else : ?>
                    <a class="gv-btn gv-btn--gold gv-btn--lg" href="<?php echo esc_url(gv_url($p['slug'])); ?>">Explore project <?php echo gv_icon('arrow'); ?></a>
                    <a class="gv-btn gv-btn--glass gv-btn--lg js-enquire" href="#enquire" data-project="<?php echo esc_attr($p['name']); ?>">Book a site visit</a>
                <?php endif; ?>
                </div>
            </div>
            <?php if (!empty($p['ai'])) : ?><span class="gv-hero__ai">Representative image</span><?php endif; ?>
        </div>
    <?php endforeach; ?>
    </div>
    <?php if ($total > 1) : ?>
    <button type="button" class="gv-hero__arrow js-hero-prev" aria-label="Previous"><?php echo gv_icon('left'); ?></button>
    <button type="button" class="gv-hero__arrow js-hero-next" aria-label="Next"><?php echo gv_icon('right'); ?></button>
    <div class="gv-hero__nav"></div>
    <?php endif; ?>
</section>
    <?php
}


/* ---------- Brochures: summary on the page, full PDF after name / mobile / email ---------- */
function gv_brochure_block($p) {
    $b = isset($p['brochure']) ? $p['brochure'] : null;
    $has = $b && !empty($b['id']);
    $intro = $b && !empty($b['intro']) ? $b['intro'] : 'The brochure has the plans, specifications and location details of ' . $p['name'] . '.';
    $points = $b && !empty($b['points']) ? $b['points'] : array_slice(array_merge($p['highlights'], $p['facts']), 0, 5);
    $img = gv_img($p, 0, true);
    ob_start(); ?>
<section class="gv-block" id="brochure">
    <p class="gv-eyebrow">Brochure</p>
    <h2>Project brochure</h2>
    <div class="gv-bro">
        <div class="gv-bro__sum">
            <div class="gv-bro__head">
                <div class="gv-bro__cover"<?php if ($img) : ?> style="background-image:url('<?php echo esc_url($img); ?>')"<?php endif; ?>>
                    <span class="gv-bro__badge">PDF<?php echo $has && !empty($b['pages']) ? ' · ' . (int) $b['pages'] . ' pages' : ''; ?></span>
                </div>
                <p><?php echo esc_html($intro); ?></p>
            </div>
            <?php if ($points) : ?>
            <ul class="gv-bro__list">
                <?php foreach ($points as $pt) : ?><li><?php echo gv_icon('check'); ?><span><?php echo esc_html($pt); ?></span></li><?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>
        <form class="gv-form gv-bro__form js-bro" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"<?php echo $has ? ' target="_blank"' : ''; ?> data-file="<?php echo $has ? '1' : '0'; ?>">
            <h3 class="gv-form__title">Get the full brochure</h3>
            <p class="gv-form__note"><?php echo $has ? 'Share your details and the brochure opens straight away.' : 'Share your details and our team will send you the brochure.'; ?></p>
            <input type="hidden" name="action" value="govianu_brochure">
            <input type="hidden" name="gv_slug" value="<?php echo esc_attr($p['slug']); ?>">
            <input type="hidden" name="back" value="<?php echo esc_url(gv_url($p['slug'])); ?>">
            <input type="hidden" name="t" value="<?php echo (int) time(); ?>">
            <label class="gv-hp" aria-hidden="true">Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
            <label class="gv-form__full"><span>Name</span><input type="text" name="gv_name" required maxlength="80" autocomplete="name"></label>
            <label><span>Mobile</span><input type="tel" name="gv_phone" required pattern="[0-9+ ]{10,15}" maxlength="15" autocomplete="tel"></label>
            <label><span>Email</span><input type="email" name="gv_email" required maxlength="120" autocomplete="email"></label>
            <button type="submit" class="gv-btn gv-btn--gold"><?php echo gv_icon('arrow'); ?> <?php echo $has ? 'Download brochure' : 'Send me the brochure'; ?></button>
            <p class="gv-form__ok" hidden><?php echo $has ? 'Thank you – the brochure is opening in a new tab.' : 'Thank you – our team will send you the brochure shortly.'; ?></p>
            <p class="gv-form__err" hidden>Please check your name, mobile and email and try again.</p>
        </form>
    </div>
</section>
    <?php
    return ob_get_clean();
}
function gv_handle_brochure() {
    $slug = sanitize_key(wp_unslash($_POST['gv_slug'] ?? ''));
    $p = $slug ? gv_project($slug) : null;
    $back = $p ? gv_url($p['slug']) : home_url('/');
    $go = function ($state) use ($back) { wp_safe_redirect($back . '#brochure-' . $state, 303); exit; };
    $t = isset($_POST['t']) ? (int) $_POST['t'] : 0;
    if (!$p || !empty($_POST['website']) || ($t && time() - $t < 3)) $go('sent');

    $name = sanitize_text_field(wp_unslash($_POST['gv_name'] ?? ''));
    $phone = preg_replace('/[^0-9+]/', '', wp_unslash($_POST['gv_phone'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['gv_email'] ?? ''));
    $digits = preg_replace('/\D/', '', $phone);
    if ($name === '' || strlen($digits) < 10 || strlen($digits) > 13 || !is_email($email)) $go('error');

    $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
    $key = 'gv_bro_' . md5($ip);
    $n = (int) get_transient($key);
    $spam = $n >= 10;
    set_transient($key, $n + 1, HOUR_IN_SECONDS);

    $has = !empty($p['brochure']['id']);
    if (!$spam) {
        $body = implode("\n", [
            'Brochure ' . ($has ? 'downloaded' : 'requested (no PDF on the site yet – please send it)'),
            'Name: ' . $name,
            'Mobile: ' . $phone,
            'Email: ' . $email,
            'Project: ' . $p['name'],
            'Page: ' . gv_url($p['slug']),
            'Time: ' . wp_date('d M Y, h:i A'),
        ]);
        $id = wp_insert_post([
            'post_type' => 'gv_enquiry', 'post_status' => 'private',
            'post_title' => 'Brochure – ' . $name . ' – ' . $phone . ' – ' . $p['name'],
            'post_content' => $body,
        ]);
        if ($id && !is_wp_error($id)) {
            update_post_meta($id, 'gv_phone', $phone);
            update_post_meta($id, 'gv_email', $email);
            update_post_meta($id, 'gv_project', $p['slug']);
            update_post_meta($id, 'gv_kind', 'brochure');
        }
        wp_mail(GV_EMAIL, 'Brochure ' . ($has ? 'download' : 'request') . ': ' . $name . ' – ' . $p['name'], $body, ['Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $name . ' <' . $email . '>']);
    }
    if ($has) {
        wp_redirect('https://drive.google.com/file/d/' . rawurlencode($p['brochure']['id']) . '/view', 303);
        exit;
    }
    $go('sent');
}
add_action('admin_post_nopriv_govianu_brochure', 'gv_handle_brochure');
add_action('admin_post_govianu_brochure', 'gv_handle_brochure');

/* Projects that were merged keep their old address working */
add_action('template_redirect', function () {
    $slug = get_query_var('gv_project');
    if (!$slug || gv_project($slug)) return;
    $moved = isset(gv_data()['moved']) ? gv_data()['moved'] : [];
    if (isset($moved[$slug])) { wp_safe_redirect(gv_url($moved[$slug]), 301); exit; }
}, 2);

/* ---------- Showcase: big photo slides (like the coffee-estate banner) ---------- */
function gv_showcase_items($slugs_or_filter, $max = 8) {
    if (is_array($slugs_or_filter)) {
        $out = [];
        foreach ($slugs_or_filter as $s) { $p = gv_project($s); $img = $p ? gv_img($p, 0) : ''; if ($img) $out[] = [$p, $img]; }
        return $out;
    }
    return gv_hero_filter_slides($slugs_or_filter, $max);
}
function gv_showcase($items, $eyebrow = '', $id = '') {
    if (!$items) return;
    $items = array_slice($items, 0, 8); ?>
<section class="gv-show"<?php echo $id ? ' id="' . esc_attr($id) . '"' : ''; ?> aria-roledescription="carousel" aria-label="<?php echo esc_attr($eyebrow ?: 'Projects'); ?>">
    <?php foreach ($items as $i => $s) : $p = $s[0]; $pr = gv_price_short($p); ?>
    <div class="gv-show__slide<?php echo $i ? '' : ' is-on'; ?>" style="background-image:url('<?php echo esc_url($s[1]); ?>')"<?php echo $i ? ' aria-hidden="true"' : ''; ?>>
        <div class="gv-wrap gv-show__in">
            <p class="gv-eyebrow"><?php echo esc_html($eyebrow ? $eyebrow : gv_status_label($p['status'])); ?></p>
            <h2><?php echo esc_html($p['name']); ?></h2>
            <p class="gv-show__where"><?php echo gv_icon('pin'); ?> <?php echo esc_html(gv_where($p)); ?> · <?php echo esc_html(gv_status_label($p['status'])); ?></p>
            <p><?php echo esc_html($p['tagline']); ?><?php echo $pr ? ' – ' . esc_html($pr) : ''; ?></p>
            <div class="gv-hero__btns">
                <a class="gv-btn gv-btn--gold gv-btn--lg" href="<?php echo esc_url(gv_url($p['slug'])); ?>">Explore <?php echo esc_html(preg_replace('/^Govianu\s+/', '', $p['name'])); ?></a>
                <a class="gv-btn gv-btn--glass gv-btn--lg js-enquire" href="#enquire" data-project="<?php echo esc_attr($p['name']); ?>">Book a site visit</a>
            </div>
        </div>
        <?php if (!empty($p['ai'])) : ?><span class="gv-hero__ai">Representative image</span><?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php if (count($items) > 1) : ?>
    <button type="button" class="gv-show__arrow gv-show__arrow--prev" aria-label="Previous"><?php echo gv_icon('left'); ?></button>
    <button type="button" class="gv-show__arrow gv-show__arrow--next" aria-label="Next"><?php echo gv_icon('right'); ?></button>
    <div class="gv-show__dots"><?php foreach ($items as $i => $s) : ?><button type="button" aria-label="<?php echo esc_attr($s[0]['name']); ?>"<?php echo $i ? '' : ' class="is-on"'; ?>></button><?php endforeach; ?></div>
    <?php endif; ?>
</section>
<?php }

function gv_about_block() {
    $p = gv_project('grace-garden'); $img = $p ? gv_img($p, 0) : ''; ?>
<section class="gv-about gv-about--home" id="about">
    <div class="gv-wrap gv-about__in">
        <div class="gv-about__img gv-reveal"><?php if ($img) : ?><img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($p['name']); ?>" loading="lazy"><?php endif; ?><span class="gv-about__badge"><b>Since</b>2010</span></div>
        <div class="gv-about__text gv-reveal">
            <p class="gv-eyebrow">About Govianu</p>
            <h2>Boutique homes in the city's best addresses</h2>
            <p>Govianu Group has delivered over 1 million sq ft of homes and commercial space across Bengaluru and Mysuru. Our buildings are small by design – few homes per floor and open space on three sides – so every family gets light, air and privacy.</p>
            <p>Alongside homes we offer ready commercial floors, approved plots and land, and coffee estate investments in Chikmagalur.</p>
            <ul class="gv-ticks">
                <li><?php echo gv_icon('check'); ?> <?php echo count(gv_projects('completed')); ?> completed projects</li>
                <li><?php echo gv_icon('check'); ?> OC and CC approved buildings</li>
                <li><?php echo gv_icon('check'); ?> Documents shared before you book</li>
            </ul>
            <div class="gv-hero__btns">
                <a class="gv-btn gv-btn--gold" href="<?php echo esc_url(home_url('/about-us/')); ?>">More about us</a>
                <a class="gv-btn gv-btn--outline" href="<?php echo esc_url(gv_url('completed')); ?>">See completed projects</a>
            </div>
        </div>
    </div>
</section>
<?php }
