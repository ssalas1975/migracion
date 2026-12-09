<?php

defined( 'ABSPATH' ) || exit;
use Eventin\Template\TemplateModel;

if ( wp_is_block_theme() ) {
    include \Wpeventin::templates_dir() . 'template-parts/block-theme-header.php';
} else {
    get_header();
}

    $default_template_name = [
        'event-one'     => 'event-template-one',
        'event-two'     => 'event-template-two',
        'event-three'   => 'event-template-three',
    ];

    $event_id = get_the_ID();

    // One wrapper for the whole template. Some themes (Astra's .ast-container)
    // are flex rows; without it every top-level section of the design became
    // a column next to the others and the page scrolled sideways.
    echo '<div class="etn-event-template-content">';

    // Buffer the template so tab links to hidden (empty) sections can be dropped.
    ob_start();

    // Check if password is required
    if ( post_password_required( $event_id ) ) {
        echo get_the_password_form( $event_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_the_password_form() is a trusted WP core function.
    } else {
        // Same rule as the template_include callback: a layout slug is the
        // event's own choice, only a missing template post falls back.
        $template_id = \Eventin\Event\EventTemplate::resolve_layout_id( $event_id );

        if ( ! $template_id ) {
            $template_id = etn_get_option( 'event_template', 'event-one' );
        }

        $template = new TemplateModel( $template_id );

        if ( $template && get_post_type( $template_id ) == 'etn-template' ) {
            $template->render_content( '', $event_id );
        } else {
            $default_name = isset( $default_template_name[ $template_id ] )
                ? $default_template_name[ $template_id ]
                : $default_template_name['event-one'];

            $template->render_content( $default_name, $event_id );
        }
    }

    echo \Eventin\Blocks\EmptySectionPruner::remove_dead_anchor_items( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered block HTML; only whole <li> items are removed.
    echo '</div>';

    if ( wp_is_block_theme() ) {
        include \Wpeventin::templates_dir() . 'template-parts/block-theme-footer.php';
    } else {
        get_footer();
    }
?>
