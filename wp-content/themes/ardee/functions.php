<?php

function ardee_enqueue_assets() {

    // Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond&family=DM+Sans&display=swap', [], null);

    // Swiper CSS
    wp_enqueue_style('swiper-css', 'https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.css');

    // Tailwind CDN
        wp_enqueue_script('tailwind', 'https://cdn.tailwindcss.com', [], null, false);


    // Main stylesheet
    wp_enqueue_style('main-style', get_stylesheet_uri());

    // Swiper JS
    wp_enqueue_script('swiper-js', 'https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js', [], null, true);

    // Custom JS (optional)
    wp_enqueue_script('custom-js', get_template_directory_uri() . '/assets/js/main.js', [], null, true);
}

add_action('wp_enqueue_scripts', 'ardee_enqueue_assets');


// Enable menus
function ardee_theme_setup() {
    register_nav_menus([
        'primary' => 'Primary Menu'
    ]);
}
add_action('after_setup_theme', 'ardee_theme_setup');



/* ── Nav Walker: renders each menu item as a styled <a> ── */
class Ardee_Nav_Walker extends Walker_Nav_Menu {

    public function start_el(&$output, $data_object, $depth = 0, $args = null, $current_object_id = 0) {
        $item = $data_object;

        // Active state
        $is_active = in_array('current-menu-item', $item->classes)
                  || in_array('current-page-ancestor', $item->classes);

        $active_class = $is_active
            ? 'text-white bg-ardee font-semibold'
            : 'text-ink-mid hover:text-ardee hover:bg-ardee/[0.06]';

        // data-section for JS routing (set via 'CSS Classes' in WP menu editor)
        $data_section = '';
        foreach ($item->classes as $class) {
            if (strpos($class, 'section-') === 0) {
                $data_section = 'data-section="' . esc_attr(str_replace('section-', '', $class)) . '"';
            }
        }

        $output .= sprintf(
            '<a href="%s" %s class="text-[13px] font-medium no-underline px-[18px] py-[9px] rounded-full
                transition-all duration-200 cursor-pointer tracking-[0.2px] %s">%s</a>',
            esc_url($item->url),
            $data_section,
            esc_attr($active_class),
            esc_html($item->title)
        );
    }

    // Suppress <li> wrapper — we only want bare <a> tags
    public function start_lvl(&$output, $depth = 0, $args = null) {}
    public function end_lvl(&$output, $depth = 0, $args = null) {}
    public function end_el(&$output, $data_object, $depth = 0, $args = null) {}
}

/* ── Fallback if no menu is assigned yet ── */
function ardee_nav_fallback() {
    $pages = [
        'Prospectus' => '#prospectus',
        'News'       => '#news',
    ];
    foreach ($pages as $label => $url) {
        printf(
            '<a href="%s" class="text-[13px] font-medium text-ink-mid no-underline px-[18px] py-[9px]
                rounded-full transition-all duration-200 cursor-pointer hover:text-ardee hover:bg-ardee/[0.06]
                tracking-[0.2px]">%s</a>',
            esc_url($url),
            esc_html($label)
        );
    }
}

/* ── Customizer: logo upload + CTA label ── */
function ardee_customizer($wp_customize) {
    // Logo
    $wp_customize->add_setting('ardee_logo', ['sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'ardee_logo', [
        'label'   => 'Header Logo',
        'section' => 'title_tagline',
    ]));
    // CTA label
    $wp_customize->add_setting('ardee_cta_label', [
        'default'           => 'Contact Us',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('ardee_cta_label', [
        'label'   => 'Header CTA Button Label',
        'section' => 'title_tagline',
        'type'    => 'text',
    ]);
}
add_action('customize_register', 'ardee_customizer');


/* ── Reading time helper ── */
function ardee_reading_time($post_id = null) {
    $content   = get_post_field('post_content', $post_id ?: get_the_ID());
    $word_count = str_word_count(wp_strip_all_tags($content));
    $minutes   = max(1, (int) ceil($word_count / 200));
    return $minutes;
}

/* ── Related posts by shared category ── */
function ardee_get_related_posts($post_id, $count = 3) {
    $cats = wp_get_post_categories($post_id);
    return new WP_Query([
        'category__in'        => $cats,
        'post__not_in'        => [$post_id],
        'posts_per_page'      => $count,
        'orderby'             => 'date',
        'order'               => 'DESC',
        'ignore_sticky_posts' => 1,
    ]);
}

/* ── Featured image in RSS (good for SEO) ── */
add_filter('the_excerpt_rss', 'ardee_featured_image_rss');
function ardee_featured_image_rss($content) {
    if (has_post_thumbnail()) {
        $content = get_the_post_thumbnail(null, 'medium') . $content;
    }
    return $content;
}

/* ── Add post thumbnail support ── */
add_theme_support('post-thumbnails');
add_image_size('ardee-hero',    1440, 620,  true);
add_image_size('ardee-card',    640,  400,  true);
add_image_size('ardee-related', 144,  104,  true);


/* ── Category colour map for blog cards ── */
function ardee_cat_color($slug) {
    $map = [
        'academics'    => ['bg' => '#e8f0f7', 'text' => '#194264', 'dot' => '#194264'],
        'montessori'   => ['bg' => '#fdf0ef', 'text' => '#992723', 'dot' => '#992723'],
        'campus-life'  => ['bg' => '#ecfdf5', 'text' => '#065f46', 'dot' => '#10b981'],
        'sports'       => ['bg' => '#ecfdf5', 'text' => '#065f46', 'dot' => '#10b981'],
        'arts'         => ['bg' => '#fffbeb', 'text' => '#92400e', 'dot' => '#f59e0b'],
        'admissions'   => ['bg' => '#eff6ff', 'text' => '#1e40af', 'dot' => '#3b82f6'],
        'faculty'      => ['bg' => '#f5f3ff', 'text' => '#5b21b6', 'dot' => '#8b5cf6'],
        'teachers'     => ['bg' => '#f5f3ff', 'text' => '#5b21b6', 'dot' => '#8b5cf6'],
    ];
    return $map[$slug] ?? ['bg' => '#e8f0f7', 'text' => '#194264', 'dot' => '#194264'];
}