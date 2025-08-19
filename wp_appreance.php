<?php
/**
 * Plugin Name: WP Appreance
 * Description: The plugin allows site administrators to customize various visual aspects of their WordPress site through the WordPress admin panel, including font setting, color customization, page width. * Version: 1.1
 * Author: Moti Raj Gautam
 */

// Ensure WordPress environment
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Register settings on admin_init
add_action('admin_init', 'wp_appreance_register_settings');
function wp_appreance_register_settings() {
    register_setting('wp_appreance_group', 'wp_appreance_font_size', array(
        'type' => 'integer',
        'sanitize_callback' => 'absint',
        'default' => 16
    ));
    register_setting('wp_appreance_group', 'wp_appreance_background_color', array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_hex_color',
        'default' => '#2596be'
    ));
    register_setting('wp_appreance_group', 'wp_appreance_header_color', array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_hex_color',
        'default' => '#2596be'
    ));
    register_setting('wp_appreance_group', 'wp_appreance_header_text_color', array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_hex_color',
        'default' => '#FCFCFA'
    ));
    register_setting('wp_appreance_group', 'wp_appreance_footer_color', array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_hex_color',
        'default' => '#2596be'
    ));
    register_setting('wp_appreance_group', 'wp_appreance_page_width', array(
        'type' => 'integer',
        'sanitize_callback' => 'absint',
        'default' => 1520
    ));
    register_setting('wp_appreance_group', 'wp_appreance_footer_text_color', array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_hex_color',
        'default' => '#FCFCFA'
    ));
    register_setting('wp_appreance_group', 'wp_appreance_font_family', array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default' => 'Roboto'
    ));
    // Add settings section
    add_settings_section(
        'wp_appreance_section',
        'Appearance Settings',
        null,
        'wp_appreance'
    );

    // Add font size field
    add_settings_field(
        'wp_appreance_font_size',
        'Font Size (px)',
        'wp_appreance_font_size_callback',
        'wp_appreance',
        'wp_appreance_section'
    );

    // Add background color field
    add_settings_field(
        'wp_appreance_background_color',
        'Page Background Color',
        'wp_appreance_background_color_callback',
        'wp_appreance',
        'wp_appreance_section'
    );
      // Add page width field
    add_settings_field(
        'wp_appreance_page_width',
        'Page Width (px)',
        'wp_appreance_page_width_callback',
        'wp_appreance',
        'wp_appreance_section'
    );
       // Add header color field
       add_settings_field(
        'wp_appreance_header_color',
        'Header Color',
        'wp_appreance_header_color_callback',
        'wp_appreance',
        'wp_appreance_section'
    );
           // Add header text color field
           add_settings_field(
            'wp_appreance_header_text_color',
            'Header Text Color',
            'wp_appreance_header_text_color_callback',
            'wp_appreance',
            'wp_appreance_section'
        );
        // Add footer color field
       add_settings_field(
        'wp_appreance_footer_color',
        'Footer Color',
        'wp_appreance_footer_color_callback',
        'wp_appreance',
        'wp_appreance_section'
    );
        // Add footer text color field
        add_settings_field(
            'wp_appreance_footer_text_color',
            'Footer Text Color',
            'wp_appreance_footer_text_color_callback',
            'wp_appreance',
            'wp_appreance_section'
        );
        // Add Font family field
        add_settings_field(
            'wp_appreance_font_family',
            'Google Font Family for Whole Site',
            'wp_appreance_font_family_callback',
            'wp_appreance',
            'wp_appreance_section'
        );
}

// Callback for font size field
function wp_appreance_font_size_callback() {
    $value = get_option('wp_appreance_font_size', 16);
    echo '<input type="number" name="wp_appreance_font_size" value="' . esc_attr($value) . '" min="8" max="72" /> px';
}

// Callback for background color field
function wp_appreance_background_color_callback() {
    $value = get_option('wp_appreance_background_color', '#2596be');
    echo '<input type="color" name="wp_appreance_background_color" value="' . esc_attr($value) . '" />';
}
// Callback for header color field
function wp_appreance_header_color_callback() {
    $value = get_option('wp_appreance_header_color', '#2596be');
    echo '<input type="color" name="wp_appreance_header_color" value="' . esc_attr($value) . '" />';
}
// Callback for header text color field
function wp_appreance_header_text_color_callback() {
    $value = get_option('wp_appreance_header_text_color', '#FCFCFA');
    echo '<input type="color" name="wp_appreance_header_text_color" value="' . esc_attr($value) . '" />';
}
// Callback for footer color field
function wp_appreance_footer_color_callback() {
    $value = get_option('wp_appreance_footer_color', '#2596be');
    echo '<input type="color" name="wp_appreance_footer_color" value="' . esc_attr($value) . '" />';
}
// Callback for footer text color field
function wp_appreance_footer_text_color_callback() {
    $value = get_option('wp_appreance_footer_text_color', '#FCFCFA');
    echo '<input type="color" name="wp_appreance_footer_text_color" value="' . esc_attr($value) . '" />';
}
// Callback for page width size
function wp_appreance_page_width_callback() {
    $value = get_option('wp_appreance_page_width', 1520);
    echo '<input type="number" name="wp_appreance_page_width" value="' . esc_attr($value) . '" min="800" max="1920" /> px';
}
//Get Google Font 
function wp_appreance_get_google_fonts() {
    $api_key = 'AIzaSyBVyNUCmMHKBqQkzMhPkXXGkwkWgme_dYQ'; // 🔁 Replace with your real key
    $transient_key = 'wp_appreance_google_fonts';

    // Check cached fonts
    $fonts = get_transient($transient_key);
    if ($fonts !== false) {
        return $fonts;
    }

    // Fetch from Google API
    $response = wp_remote_get('https://www.googleapis.com/webfonts/v1/webfonts?key=' . $api_key);

    if (is_wp_error($response)) {
        return [];
    }

    $data = json_decode(wp_remote_retrieve_body($response), true);

    if (!isset($data['items'])) {
        return [];
    }

    // Extract font families
    $fonts = wp_list_pluck($data['items'], 'family');
    sort($fonts);
    set_transient($transient_key, $fonts, DAY_IN_SECONDS); // cache for 24h

    return $fonts;
}

// Font Family Field Callback
function wp_appreance_font_family_callback() {
    $value = get_option('wp_appreance_font_family', 'Roboto');
    $fonts = wp_appreance_get_google_fonts();

    if (empty($fonts)) {
        echo '<p style="color: red;">Unable to load Google Fonts. Please check your API key.</p>';
        return;
    }

    echo '<select id="wp-appreance-font-select" name="wp_appreance_font_family">';
    foreach ($fonts as $font) {
        printf(
            '<option value="%s"%s>%s</option>',
            esc_attr($font),
            selected($value, $font, false),
            esc_html($font)
        );
    }
    echo '</select>';

    // Preview box
    echo '<p id="wp-appreance-font-preview" style="margin-top: 1em; font-size: 20px;">The quick brown fox jumps over the lazy dog.</p>';

    // Load Google Fonts JS + Preview Script
    ?>
    <script>
        function loadGoogleFont(font) {
            const slug = font.replace(/ /g, '+');
            const linkId = 'google-font-preview-style';

            // Remove old font link if it exists
            let old = document.getElementById(linkId);
            if (old) old.remove();

            // Add new Google Font link
            const link = document.createElement('link');
            link.id = linkId;
            link.rel = 'stylesheet';
            link.href = 'https://fonts.googleapis.com/css2?family=' + slug + ':wght@400;700&display=swap';
            document.head.appendChild(link);

            // Apply font to preview text
            document.getElementById('wp-appreance-font-preview').style.fontFamily = font + ', sans-serif';
        }

        document.addEventListener('DOMContentLoaded', function () {
            const select = document.getElementById('wp-appreance-font-select');
            if (select) {
                loadGoogleFont(select.value); // initial load

                select.addEventListener('change', function () {
                    loadGoogleFont(this.value);
                });
            }
        });
    </script>
    <?php
}


// Add settings page
add_action('admin_menu', 'wp_appreance_add_menu');
function wp_appreance_add_menu() {
    if (!function_exists('add_options_page')) {
        error_log('WP Appreance: add_options_page function not available');
        return;
    }
    
    add_menu_page(
        'Wordpress Appreance Settings',
        'Wordpress Appreance',
        'manage_options',
        'wp_appreance',
        'wp_appreance_settings_page',
        'dashicons-art'
    );
}

// Settings page HTML
function wp_appreance_settings_page() {
    if (!current_user_can('manage_options')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }
    
    ?>
    <div class="wrap">
        <h2>Page Appearance Settings</h2>
        <form method="post" action="options.php">
            <?php
            settings_fields('wp_appreance_group');
            do_settings_sections('wp_appreance');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

// Apply styles on frontend
add_action('wp_enqueue_scripts', 'wp_appreance_apply_styles');
function wp_appreance_apply_styles() {
    $font_size = absint(get_option('wp_appreance_font_size', 16));
    $background_color = get_option('wp_appreance_background_color', '#2596be');
    $background_width = absint(get_option('wp_appreance_page_width','1520')); // Added default value to prevent undefined
    $header_color = get_option('wp_appreance_header_color', '#2596be');   
    $header_text_color = get_option('wp_appreance_header_text_color', '#FCFCFA');
    $footer_color = get_option('wp_appreance_footer_color', '#2596be');   
    $footer_text_color = get_option('wp_appreance_footer_text_color', '#FCFCFA'); 
    $font_family = get_option('wp_appreance_font_family', 'Roboto');

    $font_family= get_option('wp_appreance_font_family');
    if ($font_family) {
        $slug = str_replace(' ', '+', $font_family);
        wp_enqueue_style('wp_appreance_font', "https://fonts.googleapis.com/css2?family={$slug}&display=swap", [], null);
    }
        $css = "body { 
        font-size: {$font_size}px;
        background-color: {$background_color};
        width:{$background_width}px;  
        font-family: {$font_family}!important;
    }
       
    h1, h2, h3, h4, h5, h6,p { 
        font-family: {$font_family}!important;
    }
  
    header.wp-block-template-part {
    background-color:{$header_color}!important;
    color:{$header_text_color}!important;
    }

.has-base-background-color {
    background-color:{$header_color} !important;
}

    footer.wp-block-template-part {
    background-color:{$footer_color}!important;
    color:{$footer_text_color}!important;
   
    }

";
    wp_register_style('wp_appreance-style', false);
    wp_enqueue_style('wp_appreance-style');
    wp_add_inline_style('wp_appreance-style', $css);
}

