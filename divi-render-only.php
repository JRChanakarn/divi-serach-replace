<?php

/**
 * Plugin Name: Custom Divi Renderer
 * Description: Lightweight renderer for common Divi-style shortcodes (section/row/column/text/image/gallery/button/video/blurb/divider/code/heading/cta) without requiring Divi.
 * Version: 0.3.0
 * Author: Junior
 */

if (! defined('ABSPATH')) {
    exit;
}

class Custom_Divi_Renderer
{
    public static function bootstrap()
    {
        add_action('init', array( __CLASS__, 'register_shortcodes' ));
        add_action('wp_enqueue_scripts', array( __CLASS__, 'enqueue_styles' ));
    }

    public static function enqueue_styles()
    {
        $css = '
		.cdr-section { padding: 40px 0; }
		.cdr-row { display: flex; flex-wrap: wrap; gap: 24px; margin: 0 auto; max-width: 1140px; }
		.cdr-col { flex: 1 0 100%; }
		.cdr-text { line_height: 1.7; }
		.cdr-text p { margin: 0 0 1em; }
		.cdr-image { text-align: center; margin: 20px 0; }
		.cdr-image img { max-width: 100%; height: auto; }
		.cdr-gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px,1fr)); gap: 12px; padding: 0; list-style: none; }
		.cdr-gallery img { width: 100%; height: auto; display: block; }
		.cdr-button { display: inline-block; background: #2ea3f2; color: #fff; padding: 12px 20px; border-radius: 4px; text-decoration: none; transition: background .2s ease; }
		.cdr-button:hover { background: #1b7dbb; color: #fff; }
		.cdr-video { margin: 24px 0; position: relative; padding-bottom: 56.25%; height: 0; }
		.cdr-video iframe, .cdr-video video { position: absolute; top:0; left:0; width:100%; height:100%; }
		.cdr-blurb { display: grid; grid-template-columns: auto 1fr; gap: 12px; align-items: start; padding: 12px 0; }
		.cdr-blurb img { max-width: 64px; height: auto; }
		.cdr-blurb-title { font-weight: 700; margin: 0 0 6px; }
		.cdr-divider { border: 0; border-bottom: 1px solid #ddd; margin: 24px 0; }
		.cdr-heading { margin: 0 0 16px; }
		.cdr-cta { background: #f7f9fc; border-radius: 8px; padding: 28px 32px; display: flex; flex-direction: column; gap: 12px; }
		.cdr-cta--dark { background: #1e1f25; color: #fff; }
		.cdr-cta-title { font-size: 1.35rem; margin: 0; }
		.cdr-cta-body { margin: 0; }
		.cdr-cta-actions { display: inline-flex; gap: 12px; align-items: center; }
		.cdr-cta--align-center { text-align: center; align-items: center; }
		.cdr-cta--align-right { text-align: right; align-items: flex-end; }
		';
        wp_register_style('custom-divi-renderer', false);
        wp_enqueue_style('custom-divi-renderer');
        wp_add_inline_style('custom-divi-renderer', $css);
    }

    public static function register_shortcodes()
    {
        add_shortcode('et_pb_section', array( __CLASS__, 'section' ));
        add_shortcode('et_pb_row', array( __CLASS__, 'row' ));
        add_shortcode('et_pb_row_inner', array( __CLASS__, 'row' ));
        add_shortcode('et_pb_column', array( __CLASS__, 'column' ));
        add_shortcode('et_pb_column_inner', array( __CLASS__, 'column' ));
        add_shortcode('et_pb_text', array( __CLASS__, 'text' ));
        add_shortcode('et_pb_image', array( __CLASS__, 'image' ));
        add_shortcode('et_pb_gallery', array( __CLASS__, 'gallery' ));
        add_shortcode('et_pb_button', array( __CLASS__, 'button' ));
        add_shortcode('et_pb_video', array( __CLASS__, 'video' ));
        add_shortcode('et_pb_blurb', array( __CLASS__, 'blurb' ));
        add_shortcode('et_pb_divider', array( __CLASS__, 'divider' ));
        add_shortcode('et_pb_code', array( __CLASS__, 'code' ));
        add_shortcode('et_pb_heading', array( __CLASS__, 'heading' ));
        add_shortcode('et_pb_cta', array( __CLASS__, 'cta' ));
    }

    private static function attr($atts, $key, $default = '')
    {
        return isset($atts[ $key ]) ? $atts[ $key ] : $default;
    }

    private static function column_basis($type)
    {
        $map = array(
            '1_2' => 50,
            '1_3' => 33.333,
            '2_3' => 66.666,
            '1_4' => 25,
            '3_4' => 75,
            '1_5' => 20,
            '2_5' => 40,
            '3_5' => 60,
            '4_5' => 80,
            '1_6' => 16.666,
            '5_6' => 83.333,
            '4_4' => 100,
        );
        return isset($map[ $type ]) ? $map[ $type ] : 100;
    }

    public static function section($atts, $content = '')
    {
        return '<section class="cdr-section">' . do_shortcode($content) . '</section>';
    }

    public static function row($atts, $content = '')
    {
        return '<div class="cdr-row">' . do_shortcode($content) . '</div>';
    }

    public static function column($atts, $content = '')
    {
        $type  = self::attr($atts, 'type', '4_4');
        $basis = self::column_basis($type);
        $style = 'style="flex-basis:' . esc_attr($basis) . '%;max-width:' . esc_attr($basis) . '%;"';
        return '<div class="cdr-col" ' . $style . '>' . do_shortcode($content) . '</div>';
    }

    public static function text($atts, $content = '')
    {
        $html = do_shortcode($content);
        return '<div class="cdr-text">' . wpautop($html) . '</div>';
    }

    public static function image($atts)
    {
        $src   = esc_url(self::attr($atts, 'src'));
        $alt   = esc_attr(self::attr($atts, 'title_text'));
        $width = trim(self::attr($atts, 'width', ''));
        $style = $width ? 'style="width:' . esc_attr($width) . ';"' : '';
        if (! $src) {
            return '';
        }
        return '<div class="cdr-image"><img src="' . $src . '" alt="' . $alt . '" ' . $style . ' /></div>';
    }

    public static function gallery($atts)
    {
        $ids = array_filter(array_map('trim', explode(',', self::attr($atts, 'gallery_ids', ''))));
        if (empty($ids)) {
            return '';
        }
        $items = array();
        foreach ($ids as $id) {
            $id  = absint($id);
            $src = wp_get_attachment_image_src($id, 'large');
            $alt = get_post_meta($id, '_wp_attachment_image_alt', true);
            if ($src) {
                $items[] = '<li><img src="' . esc_url($src[0]) . '" alt="' . esc_attr($alt) . '"></li>';
            }
        }
        if (empty($items)) {
            return '';
        }
        return '<ul class="cdr-gallery">' . implode('', $items) . '</ul>';
    }

    public static function button($atts)
    {
        $url  = esc_url(self::attr($atts, 'url', self::attr($atts, 'button_url', '#')));
        $text = esc_html(self::attr($atts, 'button_text', self::attr($atts, 'content', 'Click here')));
        if (! $url) {
            return '';
        }
        return '<a class="cdr-button" href="' . $url . '">' . $text . '</a>';
    }

    public static function video($atts)
    {
        $src = self::attr($atts, 'src', self::attr($atts, 'mp4', ''));
        if (! $src) {
            return '';
        }
        $src   = esc_url($src);
        $embed = wp_oembed_get($src);
        if ($embed) {
            return '<div class="cdr-video">' . $embed . '</div>';
        }
        return '<div class="cdr-video"><video controls src="' . $src . '"></video></div>';
    }

    public static function blurb($atts, $content = '')
    {
        $title = esc_html(self::attr($atts, 'title', ''));
        $image = esc_url(self::attr($atts, 'image', ''));
        $body  = do_shortcode($content);
        $img   = $image ? '<img src="' . $image . '" alt="' . $title . '">' : '';
        return '<div class="cdr-blurb">' . $img . '<div><p class="cdr-blurb-title">' . $title . '</p><div class="cdr-text">' . wpautop($body) . '</div></div></div>';
    }

    public static function divider()
    {
        return '<hr class="cdr-divider" />';
    }

    public static function code($atts, $content = '')
    {
        return '<div class="cdr-code">' . do_shortcode($content) . '</div>';
    }

    public static function heading($atts, $content = '')
    {
        $tag = preg_replace('/[^a-z0-9]/i', '', self::attr($atts, 'tag', 'h2'));
        if (! $tag) {
            $tag = 'h2';
        }
        $text = $content ? $content : self::attr($atts, 'title', '');
        return '<' . $tag . ' class="cdr-heading">' . esc_html($text) . '</' . $tag . '>';
    }

    public static function cta($atts, $content = '')
    {
        $title     = esc_html(self::attr($atts, 'title', ''));
        $body      = wpautop(do_shortcode($content));
        $button    = esc_html(self::attr($atts, 'button_text', ''));
        $url       = esc_url(self::attr($atts, 'button_url', self::attr($atts, 'url', '')));
        $layout    = strtolower(self::attr($atts, 'background_layout', 'light'));
        $align     = strtolower(self::attr($atts, 'text_orientation', 'left'));
        $bg_color  = sanitize_hex_color(self::attr($atts, 'background_color', ''));

        $classes = array( 'cdr-cta' );
        if ($layout === 'dark') {
            $classes[] = 'cdr-cta--dark';
        }
        if ($align === 'center') {
            $classes[] = 'cdr-cta--align-center';
        } elseif ($align === 'right') {
            $classes[] = 'cdr-cta--align-right';
        }

        $style = $bg_color ? 'style="background:' . esc_attr($bg_color) . ';"' : '';

        $button_html = ($url && $button) ? '<div class="cdr-cta-actions"><a class="cdr-button" href="' . $url . '">' . $button . '</a></div>' : '';

        return '<div class="' . esc_attr(implode(' ', $classes)) . '" ' . $style . '>' .
            ($title ? '<h3 class="cdr-cta-title">' . $title . '</h3>' : '') .
            ($body ? '<div class="cdr-text cdr-cta-body">' . $body . '</div>' : '') .
            $button_html .
            '</div>';
    }
}
