<?php

defined( 'ABSPATH' ) || exit;
/**
 * Single Template for etn-template post type
 *
 * @package Eventin
 * @since 4.0.43
 */

use Etn\Utils\Helper;
use Eventin\Template\TemplateModel;

if ( wp_is_block_theme() ) {
    include \Wpeventin::templates_dir() . 'template-parts/block-theme-header.php';
} else {
    get_header();
}

// Load ticket layout style
wp_enqueue_style( 'etn-ticket-markup' );
wp_enqueue_style( 'etn-blocks-style' );

// Full-width the single-template wrapper (shared by all builder branches below).
wp_add_inline_style( 'etn-blocks-style', '.ast-container .etn-template-single-wrapper { flex-basis: 100%; }' );

// Include QR Code related scripts when pro plugin is activated
if ( class_exists( 'Wpeventin_Pro' ) ) {
    wp_enqueue_script( 'etn-qr-code' );
    wp_enqueue_script( 'etn-qr-code-scanner' );
    wp_enqueue_script( 'etn-qr-code-custom' );
}

$template_id = get_the_ID();

if ( ! $template_id ) {
    printf( '<p>%s</p>', esc_html__( 'No template found.', 'wp-event-solution' ) );
    return;
}

$template = new TemplateModel( $template_id );
$post     = get_post( $template_id );

if ( ! $post || 'etn-template' !== $post->post_type ) {
    printf( '<p>%s</p>', esc_html__( 'Invalid template.', 'wp-event-solution' ) );
    return;
}

// Check if this template is built with Elementor
$is_elementor_template = false;
if ( did_action( 'elementor/loaded' ) ) {
    $document = \Elementor\Plugin::$instance->documents->get( $template_id );
    $is_elementor_template = $document && $document->is_built_with_elementor();
}

// Check if this template is built with Bricks. Eventin owns the single template
// for etn-template (via template_include), which bypasses Bricks' own frontend
// render — so a Bricks template would output nothing. Render its saved content here.
$is_bricks_template = ( 'bricks' === $template->get_template_builder() )
    && class_exists( '\Bricks\Frontend' )
    && defined( 'BRICKS_DB_PAGE_CONTENT' );

// For Elementor templates, render using Elementor's content method
// For Bricks templates, render the saved Bricks elements
// For other templates, get demo content
if ( $is_bricks_template ) {
    // Run the loop so get_the_ID() is the template; the Eventin Bricks elements
    // resolve the template's preview event themselves (see etn_resolve_event_id).
    while ( have_posts() ) {
        the_post();
        $bricks_data = get_post_meta( $template_id, BRICKS_DB_PAGE_CONTENT, true );
        $bricks_html = ( is_array( $bricks_data ) && ! empty( $bricks_data ) )
            ? \Bricks\Frontend::render_data( $bricks_data )
            : '';

        // Demo templates imported via "Use this template" store their markup as
        // blocks in post_content while still tagged as Bricks (no Bricks content
        // yet). Fall back to the demo/block content so they aren't blank.
        if ( '' === trim( (string) $bricks_html ) ) {
            $bricks_html = $template->get_demo_content();
        }
        ?>
        <div class="etn-template-single-wrapper etn-event-template-content">
            <div class="etn-template-content">
                <?php
                // Builder markup is generated server side from template data that only
                // users who can edit this etn-template post can author, so it is output as
                // rendered -- the same trust model as the_content(). wp_kses_post() is not
                // usable here: it drops the venue map <iframe>, every <svg> icon, the
                // accordion/countdown <script>, the ticket and RSVP <form>/<input>/<select>,
                // and the per-block <style> emitted by AbstractBlock::render_frontend_css().
                // Helper::kses() does not fit either -- its allowlist has no svg, script or
                // style attribute. Widening an allowlist does not rescue it: kses entity-
                // normalizes script and style bodies (`a < 2 && b` collapses to `a`) and
                // safecss_filter_attr() still strips the transition property.
                echo Helper::render( $bricks_html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper::render() is a passthrough; builder-rendered markup, see note above.
                ?>
            </div>
        </div>
        <?php
    }
    // the_post() leaves the global $post pointing at the template; anything rendered
    // after this block (footer widgets, related content) would inherit it.
    wp_reset_postdata();
} elseif ( $is_elementor_template ) {
    // Set up the WordPress loop for Elementor
    while ( have_posts() ) {
        the_post();
        ?>
        <div class="etn-template-single-wrapper etn-event-template-content">
            <div class="etn-template-content">
                <?php the_content(); ?>
            </div>
        </div>
        <?php
    }
    wp_reset_postdata();
} else {
    $template_html = $template->get_demo_content();

    // Ticket templates get the ticket page's own wrapper and Print / Download
    // buttons, so the sample ticket can be checked as a PDF too (the PDF is
    // where cut-off text shows up). Same markup and scripts as
    // templates/template-parts/attendee/ticket-markup-block.php.
    $is_ticket_preview = 'ticket' === $template->get_type();
    if ( $is_ticket_preview ) {
        wp_enqueue_script( 'etn-pdf-gen' );
        wp_enqueue_script( 'etn-html-2-canvas' );
        wp_enqueue_script( 'etn-dom-purify-pdf' );
        wp_enqueue_script( 'html-to-image' );
        $sample_file_name = ( sanitize_title( get_the_title( $template_id ) ) ?: 'ticket' ) . '-sample';
    }
    ?>
    <div class="etn-template-single-wrapper etn-event-template-content">
        <div class="etn-template-content">
            <?php if ( $is_ticket_preview ) : ?>
            <div class="etn-ticket-download-wrapper"><div class="etn-ticket-wrap" id="etn_attendee_details_to_print"><div class="etn-ticket-wrapper"><div class="etn-ticket-main-wrapper"><div class="etn-ticket">
            <?php endif; ?>
            <?php echo Helper::render( $template_html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper::render() is a passthrough; block/Elementor-rendered markup. ?>
            <?php if ( $is_ticket_preview ) : ?>
            </div></div></div></div></div>
            <div class="etn-download-ticket">
                <button class="etn-btn button etn-print-ticket-btn" id="etn_ticket_print_btn" data-ticketname="<?php echo esc_attr( $sample_file_name ); ?>"><?php esc_html_e( 'Print', 'wp-event-solution' ); ?></button>
                <button class="etn-btn button etn-download-ticket-btn" id="etn_ticket_download_btn" data-ticketname="<?php echo esc_attr( $sample_file_name ); ?>"><?php esc_html_e( 'Download', 'wp-event-solution' ); ?></button>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php
}
?>

<?php
if ( wp_is_block_theme() ) {
    include \Wpeventin::templates_dir() . 'template-parts/block-theme-footer.php';
} else {
    get_footer();
}
