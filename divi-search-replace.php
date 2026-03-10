<?php

/**
 * Plugin Name: Custom Divi Search & Replace
 * Description: Convert Divi-style shortcodes to static HTML by rendering them and saving the output back to post_content.
 * Version: 0.1.0
 * Author: Junior
 */

if (! defined('ABSPATH')) {
    exit;
}

class Custom_Divi_Search_Replace
{
    public static function bootstrap()
    {
        add_action('plugins_loaded', array( __CLASS__, 'ensure_renderer' ));

        if (defined('WP_CLI') && WP_CLI) {
            WP_CLI::add_command('divi-render replace', array( __CLASS__, 'cli_replace' ));
        }
    }

    public static function ensure_renderer()
    {
        if (! class_exists('Custom_Divi_Renderer')) {
            $renderer_file = plugin_dir_path(__FILE__) . 'divi-render-only.php';
            if (file_exists($renderer_file)) {
                require_once $renderer_file;
            }
        }

        if (class_exists('Custom_Divi_Renderer')) {
            Custom_Divi_Renderer::bootstrap();
        }
    }

    public static function cli_replace($args, $assoc_args)
    {
        $post_type = isset($assoc_args['post_type']) ? $assoc_args['post_type'] : 'any';
        $status    = isset($assoc_args['status']) ? array_map('trim', explode(',', $assoc_args['status'])) : array( 'publish', 'draft', 'future', 'private', 'pending' );
        $dry_run   = isset($assoc_args['dry-run']);

        $ids = get_posts(array(
            'post_type'      => $post_type,
            'post_status'    => $status,
            'posts_per_page' => -1,
            'fields'         => 'ids',
        ));

        if (empty($ids)) {
            WP_CLI::warning('No posts found matching criteria.');
            return;
        }

        $progress = \WP_CLI\Utils\make_progress_bar('Rendering Divi shortcodes', count($ids));
        $updated  = 0;

        foreach ($ids as $id) {
            $progress->tick();

            $post = get_post($id);
            if (! $post || ! self::contains_divi_shortcode($post->post_content)) {
                continue;
            }

            $rendered = do_shortcode($post->post_content);

            if ($rendered === $post->post_content) {
                continue;
            }

            if ($dry_run) {
                WP_CLI::log('Would update post ' . $id . ' (' . $post->post_title . ')');
                $updated++;
                continue;
            }

            wp_update_post(array(
                'ID'         => $id,
                'post_content' => $rendered,
                'edit_date'  => true,
            ));

            $updated++;
        }

        $progress->finish();

        $message = $dry_run ? 'Posts that would be updated: ' . $updated : 'Posts updated: ' . $updated;
        WP_CLI::success($message);
    }

    private static function contains_divi_shortcode($content)
    {
        return (bool) preg_match('/\\[et_pb_[a-z0-9_]+/i', $content);
    }
}

Custom_Divi_Search_Replace::bootstrap();
