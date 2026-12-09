<?php

/**
 * Template Block Assets
 *
 * @package Eventin
 */
namespace Eventin\Template;

defined( 'ABSPATH' ) || exit;

use Eventin\Enqueue\ChunkManifest;
use Eventin\Interfaces\HookableInterface;
use Wpeventin;

/**
 * TemplateBlockAssets class
 *
 * Handles template builder specific scripts and assets
 */
class TemplateBlockAssets implements HookableInterface
{
    /**
     * Register hooks
     *
     * @return  void
     */
    public function register_hooks(): void
    {
        add_action('enqueue_block_assets', [$this, 'blocks_assets']);
        add_action('enqueue_block_assets', [$this, 'register_event_selection_button']);
        add_action('wp_enqueue_scripts', [$this, 'frontend_blocks_assets']);
        add_action('elementor/editor/before_enqueue_scripts', [$this, 'register_template_save_elementor']);
        add_filter('allowed_block_types_all', [$this, 'template_allowed_blocks'], 10, 2);
    }

    /**
     * Basic layout and text blocks offered next to Eventin's own blocks.
     */
    const TEMPLATE_CORE_BLOCKS = [
        'core/paragraph', 'core/heading', 'core/list', 'core/list-item', 'core/quote', 'core/table',
        'core/image', 'core/gallery', 'core/cover', 'core/media-text', 'core/video',
        'core/group', 'core/columns', 'core/column', 'core/buttons', 'core/button',
        'core/separator', 'core/spacer', 'core/social-links', 'core/social-link',
        'core/html', 'core/shortcode', 'core/block',
    ];

    /**
     * In an Eventin template the inserter listed every block on the site (about
     * 200: WooCommerce checkout, booking plugins, embeds) with Eventin's last.
     * Offer Eventin's blocks and basic layout blocks only. Blocks already in a
     * design keep working; this only limits what can be added.
     *
     * @param bool|string[]            $allowed Allowed block names, or true for all.
     * @param \WP_Block_Editor_Context $context Editor context.
     *
     * @return bool|string[]
     */
    public function template_allowed_blocks($allowed, $context)
    {
        if (empty($context->post) || 'etn-template' !== $context->post->post_type) {
            return $allowed;
        }

        $eventin = array_filter(
            array_keys(\WP_Block_Type_Registry::get_instance()->get_all_registered()),
            fn($name) => str_starts_with($name, 'eventin-pro/') || str_starts_with($name, 'etn/')
        );
        $blocks  = array_merge(array_values($eventin), self::TEMPLATE_CORE_BLOCKS);

        // Another plugin's narrower list still wins.
        if (is_array($allowed)) {
            $blocks = array_values(array_intersect($blocks, $allowed));
        }

        /**
         * Filters the blocks offered in the Eventin template editor.
         *
         * @param string[] $blocks Block names.
         * @param \WP_Post $post   Template being edited.
         */
        return apply_filters('eventin_template_allowed_blocks', $blocks, $context->post);
    }

    /**
     * Register block assets
     *
     * @return  void
     */
    public function blocks_assets()
    {
        $screen = get_current_screen();
        if (is_admin() && $screen && $screen->is_block_editor()) {
            wp_enqueue_script(
                'etn-blocks',
                Wpeventin::plugin_url() . 'build/js/gutenberg-blocks.js',
                array_merge(
                    ['wp-blocks', 'wp-element', 'wp-editor', 'etn-dashboard'],
                    ChunkManifest::vendor_deps_for( 'gutenberg-blocks' )
                ),
                Wpeventin::version(),
                true
            );
            wp_set_script_translations('etn-blocks', 'wp-event-solution');
            wp_enqueue_style('eventin-blocks-editor-style', Wpeventin::plugin_url() . 'build/css/gutenberg-blocks.css', [], Wpeventin::version(), 'all');

            // Load the etn-icon font into the block editor canvas (iframe). Only styles
            // enqueued on enqueue_block_assets reach the iframe; the frontend/admin-page
            // enqueues of etn-icon don't, so social/icon glyphs (event-social block, etc.)
            // render blank in the editor without this.
            if (! wp_style_is('etn-icon', 'registered')) {
                wp_register_style('etn-icon', Wpeventin::plugin_url() . 'assets/css/etn-icon.css', [], Wpeventin::version(), 'all');
            }
            wp_enqueue_style('etn-icon');

            // On the public page a template gets the theme's full container, but the
            // editor caps every top-level block at the theme's content width (645px
            // in Twenty Twenty-Five, 1200px in Astra). Designs carry their own
            // widths, so the cap squeezed them and cut them off on the left.
            if ('etn-template' === $screen->post_type) {
                // The title is only the template's name and is never printed, so
                // show it as a small label instead of a big page heading.
                $editor_css = '.editor-styles-wrapper .is-root-container.is-root-container>*{max-width:none;}'
                    . '.editor-styles-wrapper .editor-post-title.editor-post-title{font-size:15px;line-height:1.4;font-weight:500;color:#6b7280;margin-bottom:16px;}';

                // Same as assets/css/ticket-markup.css: library ticket designs draw
                // the ticket shape as a "contain" background picture, so text
                // spilled past it (title above, price below) in the editor too.
                $post = get_post();
                // Also size the ticket like the ticket page does (width: max-content),
                // instead of stretching it across the whole canvas.
                if ($post && 'ticket' === get_post_meta($post->ID, 'type', true)) {
                    $editor_css .= '.editor-styles-wrapper [class*="pt-container-block-container-"]{background-size:100% 100% !important;}'
                        . '.editor-styles-wrapper .is-root-container>.wp-block{width:max-content;max-width:100%;margin-left:auto;margin-right:auto;}';
                }

                wp_add_inline_style('eventin-blocks-editor-style', $editor_css);
            }
        }
        // Load blocks-style.css on both editor and frontend
        // Note: After editing src/blocks/blocks-style.scss, run: npm run build
        wp_enqueue_style('etn-blocks-style', Wpeventin::plugin_url() . 'build/css/etn-block-styles.css', [], Wpeventin::version(), 'all');

        if (class_exists('Wpeventin_Pro')) {
            wp_register_script('etn-qr-code-block', ETN_PRO_ASSETS . 'js/qr-code.js', ['jquery'], Wpeventin::version(), false);
            wp_register_script('etn-qr-code-custom-block', ETN_PRO_ASSETS . 'js/qr-code-custom.js', ['jquery', 'etn-qr-code-block'], Wpeventin::version(), false);
        }
    }

    /**
     * Register block assets for frontend
     *
     * @return  void
     */
    public function frontend_blocks_assets()
    {
        // Ensure blocks-style.css loads on frontend
        wp_enqueue_style('etn-blocks-style', Wpeventin::plugin_url() . 'build/css/etn-block-styles.css', [], Wpeventin::version(), 'all');
    }

    /**
     * Register event selection button script for gutenberg editor
     *
     * @return  void
     */
    public function register_event_selection_button()
    {
        $screen = get_current_screen();

        if (is_admin() && $screen && $screen->post_type === 'etn-template' && $screen->is_block_editor()) {
            wp_enqueue_script(
                'etn-header-toolbar',
                Wpeventin::plugin_url() . 'build/js/template-builder-header-toolbar.js',
                array_merge(
                    ['wp-blocks', 'wp-element', 'wp-editor'],
                    ChunkManifest::vendor_deps_for( 'template-builder-header-toolbar' )
                ),
                Wpeventin::version(),
                true
            );

            // The top bar's View link was a bare arrow icon, so few people found
            // that it opens the finished template with sample data. Show its
            // label ("Preview", the post type's view_item) as text.
            wp_add_inline_style(
                'wp-edit-post',
                '.editor-header__settings > a.components-button[href*="etn-template"]{width:auto;padding:0 10px 0 6px;gap:4px}'
                . '.editor-header__settings > a.components-button[href*="etn-template"]::after{content:attr(aria-label);white-space:nowrap}'
            );
        }
    }

    /**
     * Register template save elementor script for elementor editor
     *
     * @return  void
     */
    public function register_template_save_elementor()
    {
        $screen = get_current_screen();

        // Check if we're in Elementor editor
        if (is_admin() && $screen && $screen->post_type === 'etn-template' && isset($_GET['action']) && $_GET['action'] === 'elementor') { // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- action is compared to a hardcoded string 'elementor' only; no data stored.
            // Register the html2canvas script if not already registered
            if (! wp_script_is('etn-html-2-canvas', 'registered')) {
                wp_register_script('etn-html-2-canvas', Wpeventin::plugin_url() . 'assets/lib/js/html2canvas.min.js', ['jquery'], Wpeventin::version(), false);
            }
            wp_enqueue_script('etn-template-save-elementor', Wpeventin::plugin_url() . 'build/js/elementor-scripts.js', ['etn-html-2-canvas'], Wpeventin::version(), true);
            wp_enqueue_script('etn-html-2-canvas');
        }
    }
}
